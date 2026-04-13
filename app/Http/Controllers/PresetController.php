<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePresetRequest;
use App\Http\Requests\UpdatePresetRequest;
use App\Models\Preset;
use App\Models\Product;
use Illuminate\Support\Collection;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\RedirectResponse;

class PresetController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Presets/Index', [
            'presets' => Preset::query()
                ->with('product:id,name')
                ->latest('id')
                ->paginate(10)
                ->through(fn (Preset $preset): array => [
                    'id' => $preset->id,
                    'name' => $preset->name,
                    'product' => $preset->product?->name,
                    'min_temp' => (float) $preset->min_temp,
                    'max_temp' => (float) $preset->max_temp,
                    'target_temp' => (float) $preset->target_temp,
                    'flame_level' => $preset->flame_level,
                    'fry_time' => $preset->fry_time,
                ]),
            'products' => $this->productOptions(),
            'flameLevels' => Preset::FLAME_LEVELS,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Presets/Create', [
            'products' => $this->productOptions(),
            'flameLevels' => Preset::FLAME_LEVELS,
        ]);
    }

    public function store(StorePresetRequest $request): RedirectResponse
    {
        Preset::query()->create($request->validated());

        return to_route('presets.index')->with('toast', [
            'type' => 'success',
            'message' => 'Preset berhasil ditambahkan.',
        ]);
    }

    public function edit(Preset $preset): Response
    {
        return Inertia::render('Presets/Edit', [
            'preset' => [
                'id' => $preset->id,
                'product_id' => $preset->product_id,
                'name' => $preset->name,
                'min_temp' => (float) $preset->min_temp,
                'max_temp' => (float) $preset->max_temp,
                'target_temp' => (float) $preset->target_temp,
                'flame_level' => $preset->flame_level,
                'fry_time' => $preset->fry_time,
            ],
            'products' => $this->productOptions(),
            'flameLevels' => Preset::FLAME_LEVELS,
        ]);
    }

    public function update(UpdatePresetRequest $request, Preset $preset): RedirectResponse
    {
        $preset->update($request->validated());

        return to_route('presets.index')->with('toast', [
            'type' => 'success',
            'message' => 'Preset berhasil diperbarui.',
        ]);
    }

    public function destroy(Preset $preset): RedirectResponse
    {
        $preset->delete();

        return to_route('presets.index')->with('toast', [
            'type' => 'success',
            'message' => 'Preset berhasil dihapus.',
        ]);
    }

    /**
     * @return Collection<int, array{id:int, name:string}>
     */
    private function productOptions(): Collection
    {
        return Product::query()
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn (Product $product): array => [
                'id' => $product->id,
                'name' => $product->name,
            ]);
    }
}
