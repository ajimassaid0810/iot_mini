<?php

namespace App\Http\Controllers;

use App\Models\FryLog;
use App\Models\Preset;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): Response
    {
        $recentFryLogs = FryLog::query()
            ->with([
                'product:id,name',
                'preset:id,name',
            ])
            ->latest('fry_date')
            ->latest('id')
            ->limit(5)
            ->get()
            ->map(fn (FryLog $fryLog): array => [
                'id' => $fryLog->id,
                'fry_date' => $fryLog->fry_date?->toDateString(),
                'product' => $fryLog->product?->name,
                'preset' => $fryLog->preset?->name,
                'qty' => $fryLog->qty,
                'temperature' => (float) $fryLog->temperature,
                'fry_time' => $fryLog->fry_time,
                'result' => $fryLog->result,
            ]);

        $recentSales = Sale::query()
            ->with('user:id,name')
            ->withSum('saleItems as total_qty', 'qty')
            ->latest('sale_date')
            ->latest('id')
            ->limit(5)
            ->get()
            ->map(fn (Sale $sale): array => [
                'id' => $sale->id,
                'sale_date' => $sale->sale_date?->toDateString(),
                'user' => $sale->user?->name,
                'total_qty' => (int) ($sale->total_qty ?? 0),
                'total_amount' => (float) $sale->total_amount,
                'notes' => $sale->notes,
            ]);

        return Inertia::render('Dashboard', [
            'stats' => [
                'products' => Product::query()->count(),
                'presets' => Preset::query()->count(),
                'fry_logs' => FryLog::query()->count(),
                'sales' => Sale::query()->count(),
                'fry_qty' => (int) FryLog::query()->sum('qty'),
                'revenue' => (float) Sale::query()->sum('total_amount'),
            ],
            'recentFryLogs' => $recentFryLogs,
            'recentSales' => $recentSales,
        ]);
    }
}
