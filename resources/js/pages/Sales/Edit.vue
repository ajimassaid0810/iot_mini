<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppPageHeader from '@/components/AppPageHeader.vue';
import SaleForm from '@/components/SaleForm.vue';
import { update } from '@/routes/sales';
import type { ProductOption, SaleRecord } from '@/types';

defineOptions({
    layout: {
        title: 'Edit Sales',
        description: 'Perbarui item transaksi dan total akan dihitung ulang otomatis.',
    },
});

defineProps<{
    sale: SaleRecord;
    products: ProductOption[];
}>();
</script>

<template>
    <Head title="Edit Sales" />

    <div class="space-y-6">
        <AppPageHeader
            title="Edit Sales"
            description="Sesuaikan item, qty, atau harga transaksi yang sudah tersimpan."
        />

        <SaleForm :sale="sale" :products="products" :route="update.form(sale.id)" submit-label="Update sales" />
    </div>
</template>
