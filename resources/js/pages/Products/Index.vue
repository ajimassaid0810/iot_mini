<script setup lang="ts">
import { Link, Head, router } from '@inertiajs/vue3';
import AppPageHeader from '@/components/AppPageHeader.vue';
import DataTableCard from '@/components/DataTableCard.vue';
import PaginationLinks from '@/components/PaginationLinks.vue';
import { Button } from '@/components/ui/button';
import { create, destroy, edit } from '@/routes/products';
import type { PaginatedData, ProductRecord } from '@/types';

defineOptions({
    layout: {
        title: 'Products',
        description: 'Kelola daftar produk dan harga jual yang dipakai di preset maupun penjualan.',
    },
});

defineProps<{
    products: PaginatedData<ProductRecord>;
}>();

const currency = new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0,
});

const remove = (product: ProductRecord) => {
    if (!window.confirm(`Hapus produk "${product.name}"?`)) {
        return;
    }

    router.delete(destroy.url(product.id));
};
</script>

<template>
    <Head title="Products" />

    <div class="space-y-6">
        <AppPageHeader
            title="Products"
            description="Master data produk untuk kebutuhan preset, fry logs, dan sales."
        >
            <template #actions>
                <Button as-child class="rounded-xl bg-emerald-600 text-white hover:bg-emerald-700">
                    <Link :href="create().url">Tambah produk</Link>
                </Button>
            </template>
        </AppPageHeader>

        <DataTableCard title="Daftar produk" description="Harga produk tersinkron untuk pencatatan penjualan.">
            <table class="min-w-full divide-y divide-emerald-100 text-sm">
                <thead class="bg-emerald-50/70 text-left text-xs uppercase tracking-[0.18em] text-emerald-700">
                    <tr>
                        <th class="px-6 py-4">Nama</th>
                        <th class="px-6 py-4">Harga</th>
                        <th class="px-6 py-4">Dibuat</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-emerald-100/80 bg-white">
                    <tr v-for="product in products.data" :key="product.id" class="hover:bg-emerald-50/40">
                        <td class="px-6 py-4 font-medium text-foreground">{{ product.name }}</td>
                        <td class="px-6 py-4">{{ currency.format(product.price) }}</td>
                        <td class="px-6 py-4 text-muted-foreground">{{ product.created_at }}</td>
                        <td class="px-6 py-4">
                            <div class="flex justify-end gap-2">
                                <Button as-child variant="outline" size="sm" class="rounded-xl border-emerald-200 bg-transparent">
                                    <Link :href="edit(product.id).url">Edit</Link>
                                </Button>
                                <Button
                                    type="button"
                                    variant="outline"
                                    size="sm"
                                    class="rounded-xl border-rose-200 text-rose-600 hover:bg-rose-50 hover:text-rose-700"
                                    @click="remove(product)"
                                >
                                    Hapus
                                </Button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>

            <PaginationLinks :paginator="products" />
        </DataTableCard>
    </div>
</template>
