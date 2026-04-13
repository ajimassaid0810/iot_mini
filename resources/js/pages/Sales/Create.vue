<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppPageHeader from '@/components/AppPageHeader.vue';
import SaleForm from '@/components/SaleForm.vue';
import { store } from '@/routes/sales';
import type { ProductOption } from '@/types';

defineOptions({
    layout: {
        title: 'Tambah Sales',
        description: 'Buat transaksi penjualan baru dengan multiple sale items.',
    },
});

defineProps<{
    products: ProductOption[];
}>();
</script>

<template>
    <Head title="Tambah Sales" />

    <div class="space-y-6">
        <AppPageHeader
            title="Tambah Sales"
            description="Subtotal dan total_amount dihitung otomatis dari item transaksi."
        />

        <SaleForm :products="products" :route="store.form()" submit-label="Simpan sales" />
    </div>
</template>
