<?php

namespace App\Services;

use App\Models\Package;
use Illuminate\Support\Facades\Http;

class PackageRecommendationService
{
    public function recommend(array $preferences): array
    {
        $packages = Package::visible()
            ->with('items')
            ->withAvg('reviews', 'rating')
            ->get();

        if ($packages->isEmpty()) {
            return ['source' => 'local', 'items' => []];
        }

        $aiResult = $this->askOllama($preferences, $packages);

        if ($aiResult !== null) {
            return ['source' => 'ollama', 'items' => $this->hydrate($aiResult, $packages)];
        }

        return ['source' => 'local', 'items' => $this->localRanking($preferences, $packages)];
    }

    private function askOllama(array $preferences, $packages): ?array
    {
        if (config('ai.provider') !== 'ollama') {
            return null;
        }

        $catalog = $packages->map(fn (Package $package) => [
            'id' => $package->id,
            'name' => $package->name,
            'room_type' => $package->room_type,
            'style' => $package->style,
            'price' => $package->price,
            'minimum_room' => [$package->minimum_room_length, $package->minimum_room_width, $package->minimum_room_height],
            'items' => $package->items->map(fn ($item) => $item->name . ' x' . $item->quantity)->values(),
        ])->values()->all();

        $prompt = "Kamu adalah asisten rekomendasi furniture Isiin. Pilih maksimal 3 paket paling cocok dari katalog. "
            . "Balas HANYA JSON valid berbentuk {\"recommendations\":[{\"package_id\":1,\"reason\":\"...\"}]}. "
            . "Jangan membuat package_id baru. Preferensi customer: " . json_encode($preferences) . " Katalog: " . json_encode($catalog);

        try {
            $response = Http::timeout(config('ai.timeout'))
                ->post(rtrim(config('ai.ollama_url'), '/') . '/api/generate', [
                    'model' => config('ai.ollama_model'),
                    'prompt' => $prompt,
                    'stream' => false,
                    'format' => 'json',
                ]);

            if (! $response->successful()) {
                return null;
            }

            $recommendations = json_decode($response->json('response', ''), true, 512, JSON_THROW_ON_ERROR);

            return is_array($recommendations['recommendations'] ?? null)
                ? $recommendations['recommendations']
                : null;
        } catch (\Throwable) {
            return null;
        }
    }

    private function hydrate(array $recommendations, $packages): array
    {
        $byId = $packages->keyBy('id');

        return collect($recommendations)
            ->filter(fn ($item) => isset($item['package_id'], $byId[$item['package_id']]))
            ->unique('package_id')
            ->take(3)
            ->map(fn ($item) => [
                'package' => $byId[$item['package_id']],
                'reason' => (string) ($item['reason'] ?? 'Cocok dengan preferensi ruanganmu.'),
            ])->values()->all();
    }

    private function localRanking(array $preferences, $packages): array
    {
        $length = (float) ($preferences['room_length'] ?? 0);
        $width = (float) ($preferences['room_width'] ?? 0);
        $height = (float) ($preferences['ceiling_height'] ?? 0);
        $budget = (int) ($preferences['budget'] ?? 0);

        return $packages->map(function (Package $package) use ($preferences, $length, $width, $budget) {
            $score = 0;
            $reasons = [];

            if (($preferences['room_type'] ?? '') === $package->room_type) {
                $score += 4;
                $reasons[] = 'tipe ruangan sesuai';
            }
            if (($preferences['style'] ?? '') === $package->style) {
                $score += 4;
                $reasons[] = 'gaya sesuai';
            }
            if ($budget > 0 && $package->price <= $budget) {
                $score += 3;
                $reasons[] = 'masuk budget';
            }
            if ($length > 0 && $width > 0 && $package->minimum_room_length <= $length && $package->minimum_room_width <= $width
                && (! $package->minimum_room_height || ($height > 0 && $package->minimum_room_height <= $height))) {
                $score += 3;
                $reasons[] = 'ukuran ruangan mencukupi';
            }

            return [
                'package' => $package,
                'score' => $score,
                'reason' => $reasons ? 'Cocok karena ' . implode(', ', $reasons) . '.' : 'Alternatif berdasarkan katalog yang tersedia.',
            ];
        })->sortByDesc('score')->take(3)->values()->map(fn ($item) => [
            'package' => $item['package'],
            'reason' => $item['reason'],
        ])->all();
    }
}
