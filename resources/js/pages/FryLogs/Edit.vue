<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppPageHeader from '@/components/AppPageHeader.vue';
import FryLogForm from '@/components/FryLogForm.vue';
import { update } from '@/routes/fry-logs';
import type { FryLogRecord, PresetOption, ProductOption } from '@/types';

defineOptions({
    layout: {
        title: 'Edit Fry Log',
        description: 'Perbarui detail batch penggorengan bila ada koreksi.',
    },
});

defineProps<{
    fryLog: FryLogRecord;
    products: ProductOption[];
    presets: PresetOption[];
    results: string[];
}>();
</script>

<template>
    <Head title="Edit Fry Log" />

    <div class="space-y-6">
        <AppPageHeader
            title="Edit Fry Log"
            description="Sesuaikan produk, preset, suhu, waktu, atau hasil batch."
        />

        <FryLogForm
            :fry-log="fryLog"
            :products="products"
            :presets="presets"
            :results="results"
            :route="update.form(fryLog.id)"
            submit-label="Update fry log"
        />
    </div>
</template>
