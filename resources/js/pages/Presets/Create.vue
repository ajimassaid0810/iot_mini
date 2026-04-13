<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppPageHeader from '@/components/AppPageHeader.vue';
import PresetForm from '@/components/PresetForm.vue';
import { store } from '@/routes/presets';
import type { ProductOption } from '@/types';

defineOptions({
    layout: {
        title: 'Tambah Preset',
        description: 'Buat kombinasi suhu, api, dan durasi goreng untuk produk tertentu.',
    },
});

defineProps<{
    products: ProductOption[];
    flameLevels: string[];
}>();
</script>

<template>
    <Head title="Tambah Preset" />

    <div class="space-y-6">
        <AppPageHeader
            title="Tambah Preset"
            description="Preset akan dipakai saat input fry logs."
        />

        <PresetForm
            :products="products"
            :flame-levels="flameLevels"
            :route="store.form()"
            submit-label="Simpan preset"
        />
    </div>
</template>
