<?php

namespace Database\Seeders;

use App\Models\FryLog;
use App\Models\Preset;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin IoT',
                'password' => Hash::make('password'),
            ],
        );

        $products = collect([
            ['name' => 'Kentang Goreng', 'price' => 12000],
            ['name' => 'Cireng Crispy', 'price' => 10000],
            ['name' => 'Tahu Isi', 'price' => 8000],
        ])->map(fn (array $data): Product => Product::query()->updateOrCreate(
            ['name' => $data['name']],
            ['price' => $data['price']],
        ));

        $presets = collect([
            [
                'product_id' => $products[0]->id,
                'name' => 'Kentang Standar',
                'min_temp' => 155,
                'max_temp' => 175,
                'target_temp' => 165,
                'flame_level' => 'medium',
                'fry_time' => 420,
            ],
            [
                'product_id' => $products[1]->id,
                'name' => 'Cireng Cepat',
                'min_temp' => 165,
                'max_temp' => 185,
                'target_temp' => 175,
                'flame_level' => 'high',
                'fry_time' => 300,
            ],
            [
                'product_id' => $products[2]->id,
                'name' => 'Tahu Renyah',
                'min_temp' => 150,
                'max_temp' => 170,
                'target_temp' => 160,
                'flame_level' => 'medium',
                'fry_time' => 360,
            ],
        ])->map(fn (array $data): Preset => Preset::query()->updateOrCreate(
            ['name' => $data['name']],
            $data,
        ));

        FryLog::query()->delete();
        Sale::query()->delete();

        collect([
            [
                'product_id' => $products[0]->id,
                'preset_id' => $presets[0]->id,
                'fry_date' => now()->subDays(4)->toDateString(),
                'qty' => 18,
                'temperature' => 164.5,
                'fry_time' => 415,
                'result' => 'good',
                'notes' => 'Batch pagi stabil.',
            ],
            [
                'product_id' => $products[1]->id,
                'preset_id' => $presets[1]->id,
                'fry_date' => now()->subDays(3)->toDateString(),
                'qty' => 12,
                'temperature' => 182.1,
                'fry_time' => 320,
                'result' => 'overcooked',
                'notes' => 'Api sedikit terlalu besar.',
            ],
            [
                'product_id' => $products[2]->id,
                'preset_id' => $presets[2]->id,
                'fry_date' => now()->subDays(2)->toDateString(),
                'qty' => 20,
                'temperature' => 159.8,
                'fry_time' => 355,
                'result' => 'good',
                'notes' => 'Tekstur renyah merata.',
            ],
            [
                'product_id' => $products[0]->id,
                'preset_id' => $presets[0]->id,
                'fry_date' => now()->subDay()->toDateString(),
                'qty' => 16,
                'temperature' => 153.2,
                'fry_time' => 390,
                'result' => 'undercooked',
                'notes' => 'Minyak belum stabil saat awal batch.',
            ],
            [
                'product_id' => $products[1]->id,
                'preset_id' => $presets[1]->id,
                'fry_date' => now()->toDateString(),
                'qty' => 14,
                'temperature' => 176.4,
                'fry_time' => 305,
                'result' => 'good',
                'notes' => 'Sesuai target preset.',
            ],
        ])->each(fn (array $data) => FryLog::query()->create([
            ...$data,
            'user_id' => $admin->id,
        ]));

        $this->seedSales($admin, $products);
    }

    /**
     * @param  Collection<int, Product>  $products
     */
    private function seedSales(User $admin, Collection $products): void
    {
        $sales = [
            [
                'sale_date' => now()->subDays(3)->toDateString(),
                'notes' => 'Penjualan sore ramai.',
                'items' => [
                    ['product' => $products[0], 'qty' => 6],
                    ['product' => $products[2], 'qty' => 4],
                ],
            ],
            [
                'sale_date' => now()->subDays(1)->toDateString(),
                'notes' => 'Order komunitas kantor.',
                'items' => [
                    ['product' => $products[1], 'qty' => 8],
                    ['product' => $products[0], 'qty' => 5],
                ],
            ],
            [
                'sale_date' => now()->toDateString(),
                'notes' => 'Penjualan siang.',
                'items' => [
                    ['product' => $products[2], 'qty' => 10],
                    ['product' => $products[1], 'qty' => 7],
                ],
            ],
        ];

        foreach ($sales as $saleData) {
            $sale = Sale::query()->create([
                'sale_date' => $saleData['sale_date'],
                'user_id' => $admin->id,
                'total_amount' => 0,
                'notes' => $saleData['notes'],
            ]);

            $items = collect($saleData['items'])->map(function (array $item): array {
                /** @var Product $product */
                $product = $item['product'];
                $qty = (int) $item['qty'];
                $price = (float) $product->price;

                return [
                    'product_id' => $product->id,
                    'qty' => $qty,
                    'price' => $price,
                    'subtotal' => $qty * $price,
                ];
            });

            $sale->saleItems()->createMany($items->all());

            $sale->update([
                'total_amount' => $items->sum('subtotal'),
            ]);
        }
    }
}
