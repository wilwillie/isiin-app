<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Services\PackageRecommendationService;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index(Request $request)
    {
        $packages = Package::visible()
            ->with(['vendor', 'items'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%' . $request->input('q') . '%'))
            ->when($request->filled('room_type'), fn ($q) => $q->where('room_type', $request->input('room_type')))
            ->when($request->filled('style'), fn ($q) => $q->where('style', $request->input('style')))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('packages.index', compact('packages'));
    }

    public function show(Package $package)
    {
        abort_unless($package->is_active && $package->vendor?->is_verified, 404);

        $package->load(['vendor', 'items', 'reviews.customer']);

        return view('packages.show', [
            'package'   => $package,
            'avgRating' => $package->reviews->avg('rating'),
        ]);
    }

    public function recommend(Request $request, PackageRecommendationService $recommendations)
    {
        $preferences = $request->validate([
            'room_type' => ['required', 'string', 'in:' . implode(',', array_keys(config('isiin.room_types')))],
            'style' => ['required', 'string', 'in:' . implode(',', config('isiin.styles'))],
            'budget' => ['nullable', 'integer', 'min:0'],
            'room_length' => ['required', 'numeric', 'between:0.1,1000', 'decimal:0,2'],
            'room_width' => ['required', 'numeric', 'between:0.1,1000', 'decimal:0,2'],
            'ceiling_height' => ['nullable', 'numeric', 'between:0.1,100', 'decimal:0,2'],
        ]);

        return view('packages.recommendations', [
            'preferences' => $preferences,
            'recommendations' => $recommendations->recommend($preferences),
        ]);
    }
}
