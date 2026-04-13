<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFryLogRequest;
use App\Http\Requests\UpdateFryLogRequest;
use App\Models\FryLog;
use App\Models\Preset;
use App\Models\Product;
use Illuminate\Support\Collection;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\RedirectResponse;

class FryLogController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('FryLogs/Index', [
            'fryLogs' => FryLog::query()
                ->with([
                    'product:id,name',
                    'preset:id,name',
                ])
                ->latest('fry_date')
                ->latest('id')
                ->paginate(10)
                ->through(fn (FryLog $fryLog): array => [
                    'id' => $fryLog->id,
                    'fry_date' => $fryLog->fry_date?->toDateString(),
                    'product' => $fryLog->product?->name,
                    'preset' => $fryLog->preset?->name,
                    'qty' => $fryLog->qty,
                    'temperature' => (float) $fryLog->temperature,
                    'fry_time' => $fryLog->fry_time,
                    'result' => $fryLog->result,
                    'notes' => $fryLog->notes,
                ]),
            'products' => $this->productOptions(),
            'presets' => $this->presetOptions(),
            'results' => FryLog::RESULTS,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('FryLogs/Create', [
            'products' => $this->productOptions(),
            'presets' => $this->presetOptions(),
            'results' => FryLog::RESULTS,
        ]);
    }

    public function store(StoreFryLogRequest $request): RedirectResponse
    {
        FryLog::query()->create([
            ...$request->validated(),
            'user_id' => $request->user()->id,
        ]);

        return to_route('fry-logs.index')->with('toast', [
            'type' => 'success',
            'message' => 'Log penggorengan berhasil ditambahkan.',
        ]);
    }

    public function edit(FryLog $fryLog): Response
    {
        return Inertia::render('FryLogs/Edit', [
            'fryLog' => [
                'id' => $fryLog->id,
                'product_id' => $fryLog->product_id,
                'preset_id' => $fryLog->preset_id,
                'fry_date' => $fryLog->fry_date?->toDateString(),
                'qty' => $fryLog->qty,
                'temperature' => (float) $fryLog->temperature,
                'fry_time' => $fryLog->fry_time,
                'result' => $fryLog->result,
                'notes' => $fryLog->notes,
            ],
            'products' => $this->productOptions(),
            'presets' => $this->presetOptions(),
            'results' => FryLog::RESULTS,
        ]);
    }

    public function update(UpdateFryLogRequest $request, FryLog $fryLog): RedirectResponse
    {
        $fryLog->update([
            ...$request->validated(),
            'user_id' => $request->user()->id,
        ]);

        return to_route('fry-logs.index')->with('toast', [
            'type' => 'success',
            'message' => 'Log penggorengan berhasil diperbarui.',
        ]);
    }

    public function destroy(FryLog $fryLog): RedirectResponse
    {
        $fryLog->delete();

        return to_route('fry-logs.index')->with('toast', [
            'type' => 'success',
            'message' => 'Log penggorengan berhasil dihapus.',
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

    /**
     * @return Collection<int, array{id:int, product_id:int, name:string}>
     */
    private function presetOptions(): Collection
    {
        return Preset::query()
            ->with('product:id,name')
            ->orderBy('name')
            ->get(['id', 'product_id', 'name'])
            ->map(fn (Preset $preset): array => [
                'id' => $preset->id,
                'product_id' => $preset->product_id,
                'name' => $preset->product ? "{$preset->product->name} - {$preset->name}" : $preset->name,
            ]);
    }
}
