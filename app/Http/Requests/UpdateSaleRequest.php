<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;

class UpdateSaleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'sale_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'sale_items' => ['required', 'array', 'min:1'],
            'sale_items.*.product_id' => ['required', 'integer', 'distinct', Rule::exists('products', 'id')],
            'sale_items.*.qty' => ['required', 'integer', 'min:1'],
            'sale_items.*.price' => ['required', 'numeric', 'min:0'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $items = collect($this->input('sale_items', []))
            ->filter(fn (mixed $item): bool => filled(data_get($item, 'product_id')))
            ->values()
            ->map(fn (mixed $item): array => [
                'product_id' => data_get($item, 'product_id'),
                'qty' => data_get($item, 'qty'),
                'price' => data_get($item, 'price'),
            ]);

        $this->merge([
            'sale_items' => $items->all(),
        ]);
    }

    public function after(): array
    {
        return [
            function ($validator): void {
                $invalidItem = $this->saleItems()
                    ->first(fn (array $item): bool => round($item['qty'] * $item['price'], 2) <= 0);

                if ($invalidItem !== null) {
                    $validator->errors()->add('sale_items', 'Setiap item penjualan harus memiliki subtotal lebih dari nol.');
                }
            },
        ];
    }

    /**
     * @return Collection<int, array{product_id:int, qty:int, price:float}>
     */
    private function saleItems(): Collection
    {
        return collect($this->input('sale_items', []))
            ->map(fn (array $item): array => [
                'product_id' => (int) $item['product_id'],
                'qty' => (int) $item['qty'],
                'price' => (float) $item['price'],
            ]);
    }
}
