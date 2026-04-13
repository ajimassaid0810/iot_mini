<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSaleRequest;
use App\Http\Requests\UpdateSaleRequest;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\RedirectResponse;

class SaleController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Sales/Index', [
            'sales' => Sale::query()
                ->with('user:id,name')
                ->withSum('saleItems as total_qty', 'qty')
                ->latest('sale_date')
                ->latest('id')
                ->paginate(10)
                ->through(fn (Sale $sale): array => [
                    'id' => $sale->id,
                    'sale_date' => $sale->sale_date?->toDateString(),
                    'user' => $sale->user?->name,
                    'total_qty' => (int) ($sale->total_qty ?? 0),
                    'total_amount' => (float) $sale->total_amount,
                    'notes' => $sale->notes,
                ]),
            'products' => $this->productOptions(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Sales/Create', [
            'products' => $this->productOptions(),
        ]);
    }

    public function store(StoreSaleRequest $request): RedirectResponse
    {
        $this->saveSale($request->validated(), $request->user()->id);

        return to_route('sales.index')->with('toast', [
            'type' => 'success',
            'message' => 'Penjualan berhasil ditambahkan.',
        ]);
    }

    public function edit(Sale $sale): Response
    {
        $sale->load('saleItems.product:id,name');

        return Inertia::render('Sales/Edit', [
            'sale' => [
                'id' => $sale->id,
                'sale_date' => $sale->sale_date?->toDateString(),
                'notes' => $sale->notes,
                'total_amount' => (float) $sale->total_amount,
                'sale_items' => $sale->saleItems->map(fn ($item): array => [
                    'id' => $item->id,
                    'product_id' => $item->product_id,
                    'qty' => $item->qty,
                    'price' => (float) $item->price,
                    'subtotal' => (float) $item->subtotal,
                    'product' => $item->product?->name,
                ]),
            ],
            'products' => $this->productOptions(),
        ]);
    }

    public function update(UpdateSaleRequest $request, Sale $sale): RedirectResponse
    {
        $this->saveSale($request->validated(), $request->user()->id, $sale);

        return to_route('sales.index')->with('toast', [
            'type' => 'success',
            'message' => 'Penjualan berhasil diperbarui.',
        ]);
    }

    public function destroy(Sale $sale): RedirectResponse
    {
        $sale->delete();

        return to_route('sales.index')->with('toast', [
            'type' => 'success',
            'message' => 'Penjualan berhasil dihapus.',
        ]);
    }

    /**
     * @return Collection<int, array{id:int, name:string, price:float}>
     */
    private function productOptions(): Collection
    {
        return Product::query()
            ->orderBy('name')
            ->get(['id', 'name', 'price'])
            ->map(fn (Product $product): array => [
                'id' => $product->id,
                'name' => $product->name,
                'price' => (float) $product->price,
            ]);
    }

    /**
     * @param  array{sale_date:string, notes:?string, sale_items:array<int, array{product_id:int, qty:int, price:numeric-string|float|int}>}  $validated
     */
    private function saveSale(array $validated, int $userId, ?Sale $sale = null): Sale
    {
        return DB::transaction(function () use ($validated, $userId, $sale): Sale {
            $sale ??= new Sale();

            $items = collect($validated['sale_items'])->map(fn (array $item): array => [
                'product_id' => (int) $item['product_id'],
                'qty' => (int) $item['qty'],
                'price' => round((float) $item['price'], 2),
                'subtotal' => round(((int) $item['qty']) * ((float) $item['price']), 2),
            ]);

            $sale->fill([
                'sale_date' => $validated['sale_date'],
                'user_id' => $userId,
                'notes' => $validated['notes'] ?? null,
                'total_amount' => $items->sum('subtotal'),
            ]);

            $sale->save();

            $sale->saleItems()->delete();
            $sale->saleItems()->createMany($items->all());

            return $sale->fresh(['saleItems.product', 'user']);
        });
    }
}
