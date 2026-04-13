<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppPageHeader from '@/components/AppPageHeader.vue';
import PresetForm from '@/components/PresetForm.vue';
import { update } from '@/routes/presets';
import type { PresetRecord, ProductOption } from '@/types';

defineOptions({
    layout: {
        title: 'Edit Preset',
        description: 'Perbarui konfigurasi preset agar hasil penggorengan lebih konsisten.',
    },
});

defineProps<{
    preset: PresetRecord;
    products: ProductOption[];
    flameLevels: string[];
}>();
</script>

<template>
    <Head title="Edit Preset" />

    <div class="space-y-6">
        <AppPageHeader
            title="Edit Preset"
            description="Sesuaikan suhu target, api, atau durasi preset."
        />

        <PresetForm
            :preset="preset"
            :products="products"
            :flame-levels="flameLevels"
            :route="update.form(preset.id)"
            submit-label="Update preset"
        />
    </div>
</template>
