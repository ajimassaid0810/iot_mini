<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppPageHeader from '@/components/AppPageHeader.vue';
import ProductForm from '@/components/ProductForm.vue';
import { update } from '@/routes/products';
import type { ProductRecord } from '@/types';

defineOptions({
    layout: {
        title: 'Edit Product',
        description: 'Perbarui nama produk atau harga agar data penjualan tetap akurat.',
    },
});

defineProps<{
    product: ProductRecord;
}>();
</script>

<template>
    <Head title="Edit Product" />

    <div class="space-y-6">
        <AppPageHeader
            title="Edit Product"
            description="Sesuaikan data produk yang sudah tersimpan."
        />

        <ProductForm :product="product" :route="update.form(product.id)" submit-label="Update produk" />
    </div>
</template>
