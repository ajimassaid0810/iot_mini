<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppPageHeader from '@/components/AppPageHeader.vue';
import FryLogForm from '@/components/FryLogForm.vue';
import { store } from '@/routes/fry-logs';
import type { PresetOption, ProductOption } from '@/types';

defineOptions({
    layout: {
        title: 'Tambah Fry Log',
        description: 'Masukkan hasil penggorengan baru untuk evaluasi proses.',
    },
});

defineProps<{
    products: ProductOption[];
    presets: PresetOption[];
    results: string[];
}>();
</script>

<template>
    <Head title="Tambah Fry Log" />

    <div class="space-y-6">
        <AppPageHeader
            title="Tambah Fry Log"
            description="Simpan batch penggorengan lengkap dengan suhu aktual dan hasil."
        />

        <FryLogForm
            :products="products"
            :presets="presets"
            :results="results"
            :route="store.form()"
            submit-label="Simpan fry log"
        />
    </div>
</template>
