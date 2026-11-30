@extends('layouts.app')

@section('title', 'Rekomendasi AI')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-amber-700">AI assistant</p>
            <h1 class="mt-2 page-heading">Rekomendasi untuk ruangmu</h1>
            <p class="page-subtitle">Berikut paket yang paling mendekati kebutuhan yang kamu masukkan.</p>
        </div>
        <a href="{{ route('packages.index') }}" class="btn btn-outline">Ubah preferensi</a>
    </div>

    <div class="mt-5 rounded-2xl border border-gold/30 bg-amber-50 px-4 py-3 text-sm text-ink/70">
        {{ config('isiin.room_types.' . $preferences['room_type']) }} · {{ $preferences['style'] }}
        · Ukuran {{ number_format($preferences['room_length'], 2, ',', '.') }} × {{ number_format($preferences['room_width'], 2, ',', '.') }} m
        @if (!empty($preferences['ceiling_height'])) · Tinggi {{ number_format($preferences['ceiling_height'], 2, ',', '.') }} m @endif
        @if (!empty($preferences['budget'])) · Budget maksimal Rp {{ number_format($preferences['budget'], 0, ',', '.') }} @endif
        <span class="ml-1 text-xs text-ink/45">({{ $recommendations['source'] === 'ollama' ? 'dibantu AI open-source' : 'pencocokan lokal' }})</span>
    </div>

    <div class="mt-6 grid gap-5 md:grid-cols-3">
        @forelse ($recommendations['items'] as $recommendation)
            <article class="card overflow-hidden">
                @if ($recommendation['package']->image_url)
                    <img src="{{ $recommendation['package']->image_url }}" alt="{{ $recommendation['package']->name }}" class="h-48 w-full object-cover">
                @endif
                <div class="p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-amber-700">Rekomendasi</p>
                    <h2 class="mt-2 font-serif text-xl">{{ $recommendation['package']->name }}</h2>
                    <p class="mt-2 text-sm leading-6 text-ink/65">{{ $recommendation['reason'] }}</p>
                    <p class="mt-4 font-bold">Rp {{ number_format($recommendation['package']->price, 0, ',', '.') }}</p>
                    <a href="{{ route('packages.show', $recommendation['package']) }}" class="btn btn-primary mt-4 w-full">Lihat paket</a>
                </div>
            </article>
        @empty
            <div class="card px-5 py-10 text-center md:col-span-3">
                <h2 class="font-serif text-xl">Belum ada paket yang cocok</h2>
                <p class="mt-2 text-sm text-ink/60">Coba ukuran ruangan atau preferensi lain.</p>
            </div>
        @endforelse
    </div>
@endsection
