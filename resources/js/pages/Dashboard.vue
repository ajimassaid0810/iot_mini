<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import AppPageHeader from '@/components/AppPageHeader.vue';
import AppStatCard from '@/components/AppStatCard.vue';
import DataTableCard from '@/components/DataTableCard.vue';
import ResultBadge from '@/components/ResultBadge.vue';
import { Button } from '@/components/ui/button';
import { create as createFryLog, index as fryLogsIndex } from '@/routes/fry-logs';
import { create as createProduct } from '@/routes/products';
import { create as createSale, index as salesIndex } from '@/routes/sales';

defineOptions({
    layout: {
        title: 'Dashboard',
        description: 'Ringkasan produk, preset, penggorengan, dan penjualan terbaru.',
    },
});

defineProps<{
    stats: {
        products: number;
        presets: number;
        fry_logs: number;
        sales: number;
        fry_qty: number;
        revenue: number;
    };
    recentFryLogs: Array<{
        id: number;
        fry_date: string;
        product: string;
        preset: string;
        qty: number;
        temperature: number;
        fry_time: number;
        result: string;
    }>;
    recentSales: Array<{
        id: number;
        sale_date: string;
        user: string;
        total_qty: number;
        total_amount: number;
        notes?: string | null;
    }>;
}>();

const currency = new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0,
});

const secondsToText = (seconds: number) =>
    `${Math.floor(seconds / 60)}m ${seconds % 60}s`;
</script>

<template>
    <Head title="Dashboard" />

    <div class="space-y-6">
        <AppPageHeader
            title="Ringkasan Operasional"
            description="Pantau performa produksi dan penjualan harian penggorengan dari tampilan yang cepat dibaca."
        >
            <template #actions>
                <Button as-child variant="outline" class="rounded-xl border-emerald-200 bg-white/80">
                    <Link :href="createProduct().url">Tambah produk</Link>
                </Button>
                <Button as-child variant="outline" class="rounded-xl border-emerald-200 bg-white/80">
                    <Link :href="createFryLog().url">Input fry log</Link>
                </Button>
                <Button as-child class="rounded-xl bg-emerald-600 text-white hover:bg-emerald-700">
                    <Link :href="createSale().url">Input sales</Link>
                </Button>
            </template>
        </AppPageHeader>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            <AppStatCard label="Total produk" :value="String(stats.products)" hint="Master menu aktif" />
            <AppStatCard label="Total preset" :value="String(stats.presets)" hint="Preset siap pakai" />
            <AppStatCard label="Total penggorengan" :value="String(stats.fry_logs)" hint="Histori batch tersimpan" />
            <AppStatCard label="Total penjualan" :value="String(stats.sales)" hint="Transaksi tercatat" />
            <AppStatCard label="Total qty digoreng" :value="String(stats.fry_qty)" hint="Akumulasi produksi" />
            <AppStatCard label="Total omzet" :value="currency.format(stats.revenue)" hint="Akumulasi penjualan" />
        </div>

        <div class="grid gap-6 xl:grid-cols-[1.15fr_0.85fr]">
            <DataTableCard
                title="Fry logs terbaru"
                description="Batch penggorengan terbaru lengkap dengan suhu, waktu, dan hasil."
            >
                <template #actions>
                    <Button as-child variant="outline" size="sm" class="rounded-xl border-emerald-200 bg-transparent">
                        <Link :href="fryLogsIndex().url">Lihat semua</Link>
                    </Button>
                </template>

                <table class="min-w-full divide-y divide-emerald-100 text-sm">
                    <thead class="bg-emerald-50/70 text-left text-xs uppercase tracking-[0.18em] text-emerald-700">
                        <tr>
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Produk</th>
                            <th class="px-6 py-4">Preset</th>
                            <th class="px-6 py-4">Qty</th>
                            <th class="px-6 py-4">Suhu</th>
                            <th class="px-6 py-4">Waktu</th>
                            <th class="px-6 py-4">Hasil</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-emerald-100/80 bg-white">
                        <tr v-for="log in recentFryLogs" :key="log.id" class="hover:bg-emerald-50/40">
                            <td class="px-6 py-4 font-medium text-foreground">{{ log.fry_date }}</td>
                            <td class="px-6 py-4">{{ log.product }}</td>
                            <td class="px-6 py-4 text-muted-foreground">{{ log.preset }}</td>
                            <td class="px-6 py-4">{{ log.qty }}</td>
                            <td class="px-6 py-4">{{ log.temperature.toFixed(1) }}°C</td>
                            <td class="px-6 py-4">{{ secondsToText(log.fry_time) }}</td>
                            <td class="px-6 py-4">
                                <ResultBadge :value="log.result" />
                            </td>
                        </tr>
                    </tbody>
                </table>
            </DataTableCard>

            <DataTableCard
                title="Sales terbaru"
                description="Ringkasan transaksi paling baru dan total qty terjual."
            >
                <template #actions>
                    <Button as-child variant="outline" size="sm" class="rounded-xl border-emerald-200 bg-transparent">
                        <Link :href="salesIndex().url">Lihat semua</Link>
                    </Button>
                </template>

                <div class="space-y-4 p-6">
                    <div
                        v-for="sale in recentSales"
                        :key="sale.id"
                        class="rounded-2xl border border-emerald-100 bg-emerald-50/40 p-4"
                    >
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-sm font-semibold text-foreground">{{ sale.sale_date }}</p>
                                <p class="mt-1 text-sm text-muted-foreground">{{ sale.user }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-semibold text-emerald-800">
                                    {{ currency.format(sale.total_amount) }}
                                </p>
                                <p class="mt-1 text-xs text-muted-foreground">
                                    {{ sale.total_qty }} item
                                </p>
                            </div>
                        </div>

                        <p v-if="sale.notes" class="mt-3 text-sm leading-6 text-muted-foreground">
                            {{ sale.notes }}
                        </p>
                    </div>
                </div>
            </DataTableCard>
        </div>
    </div>
</template>
