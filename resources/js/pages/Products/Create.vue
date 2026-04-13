<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppPageHeader from '@/components/AppPageHeader.vue';
import ProductForm from '@/components/ProductForm.vue';
import { store } from '@/routes/products';

defineOptions({
    layout: {
        title: 'Tambah Product',
        description: 'Tambahkan produk baru agar bisa dipakai di preset dan penjualan.',
    },
});
</script>

<template>
    <Head title="Tambah Product" />

    <div class="space-y-6">
        <AppPageHeader
            title="Tambah Product"
            description="Simpan nama produk dan harga jual awal."
        />

        <ProductForm :route="store.form()" submit-label="Simpan produk" />
    </div>
</template>
