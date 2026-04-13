<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import AppPageHeader from '@/components/AppPageHeader.vue';
import DataTableCard from '@/components/DataTableCard.vue';
import PaginationLinks from '@/components/PaginationLinks.vue';
import { Button } from '@/components/ui/button';
import { create, destroy, edit } from '@/routes/sales';
import type { PaginatedData, SaleRecord } from '@/types';

defineOptions({
    layout: {
        title: 'Sales',
        description: 'Rekap penjualan sederhana dengan beberapa item produk dalam satu transaksi.',
    },
});

defineProps<{
    sales: PaginatedData<SaleRecord>;
}>();

const currency = new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0,
});

const remove = (sale: SaleRecord) => {
    if (!window.confirm(`Hapus transaksi tanggal ${sale.sale_date}?`)) {
        return;
    }

    router.delete(destroy.url(sale.id));
};
</script>

<template>
    <Head title="Sales" />

    <div class="space-y-6">
        <AppPageHeader
            title="Sales"
            description="Transaksi penjualan dengan subtotal otomatis untuk setiap item."
        >
            <template #actions>
                <Button as-child class="rounded-xl bg-emerald-600 text-white hover:bg-emerald-700">
                    <Link :href="create().url">Tambah sales</Link>
                </Button>
            </template>
        </AppPageHeader>

        <DataTableCard title="Daftar penjualan" description="Total transaksi dihitung otomatis dari item penjualan.">
            <table class="min-w-full divide-y divide-emerald-100 text-sm">
                <thead class="bg-emerald-50/70 text-left text-xs uppercase tracking-[0.18em] text-emerald-700">
                    <tr>
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">User</th>
                        <th class="px-6 py-4">Total item</th>
                        <th class="px-6 py-4">Omzet</th>
                        <th class="px-6 py-4">Catatan</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-emerald-100/80 bg-white">
                    <tr v-for="sale in sales.data" :key="sale.id" class="hover:bg-emerald-50/40">
                        <td class="px-6 py-4 font-medium text-foreground">{{ sale.sale_date }}</td>
                        <td class="px-6 py-4">{{ sale.user }}</td>
                        <td class="px-6 py-4">{{ sale.total_qty }}</td>
                        <td class="px-6 py-4 font-semibold text-emerald-800">
                            {{ currency.format(sale.total_amount) }}
                        </td>
                        <td class="px-6 py-4 text-muted-foreground">{{ sale.notes ?? '-' }}</td>
                        <td class="px-6 py-4">
                            <div class="flex justify-end gap-2">
                                <Button as-child variant="outline" size="sm" class="rounded-xl border-emerald-200 bg-transparent">
                                    <Link :href="edit(sale.id).url">Edit</Link>
                                </Button>
                                <Button
                                    type="button"
                                    variant="outline"
                                    size="sm"
                                    class="rounded-xl border-rose-200 text-rose-600 hover:bg-rose-50 hover:text-rose-700"
                                    @click="remove(sale)"
                                >
                                    Hapus
                                </Button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>

            <PaginationLinks :paginator="sales" />
        </DataTableCard>
    </div>
</template>
