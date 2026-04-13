<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
import FormInputField from '@/components/FormInputField.vue';
import FormSelectField from '@/components/FormSelectField.vue';
import FormTextareaField from '@/components/FormTextareaField.vue';
import { Button } from '@/components/ui/button';
import { index as fryLogsIndex } from '@/routes/fry-logs';
import type { FryLogRecord, PresetOption, ProductOption } from '@/types';
import type { RouteFormDefinition } from '@/wayfinder';

const props = defineProps<{
    fryLog?: FryLogRecord;
    products: ProductOption[];
    presets: PresetOption[];
    results: string[];
    route: RouteFormDefinition<'post'>;
    submitLabel: string;
}>();

const form = useForm({
    product_id: props.fryLog?.product_id ?? '',
    preset_id: props.fryLog?.preset_id ?? '',
    fry_date: props.fryLog?.fry_date ?? '',
    qty: props.fryLog?.qty ?? '',
    temperature: props.fryLog?.temperature ?? '',
    fry_time: props.fryLog?.fry_time ?? '',
    result: props.fryLog?.result ?? '',
    notes: props.fryLog?.notes ?? '',
});

const presetOptions = computed(() =>
    props.presets.filter((preset) => {
        if (!form.product_id) {
            return true;
        }

        return String(preset.product_id) === String(form.product_id);
    }),
);

const submit = () => {
    form.submit(props.route.method, props.route.action);
};
</script>

<template>
    <form
        class="space-y-6 rounded-2xl border border-white/60 bg-white/95 p-6 shadow-sm shadow-emerald-950/5 ring-1 ring-emerald-100/60"
        @submit.prevent="submit"
    >
        <div class="grid gap-5 md:grid-cols-2">
            <FormInputField
                id="fry_date"
                v-model="form.fry_date"
                label="Tanggal"
                type="date"
                :error="form.errors.fry_date"
            />

            <FormSelectField
                id="product_id"
                v-model="form.product_id"
                label="Produk"
                :options="products"
                placeholder="Pilih produk"
                :error="form.errors.product_id"
            />

            <FormSelectField
                id="preset_id"
                v-model="form.preset_id"
                label="Preset"
                :options="presetOptions"
                placeholder="Pilih preset"
                :error="form.errors.preset_id"
            />

            <FormInputField
                id="qty"
                v-model="form.qty"
                label="Jumlah digoreng"
                type="number"
                min="1"
                :error="form.errors.qty"
            />

            <FormInputField
                id="temperature"
                v-model="form.temperature"
                label="Suhu aktual"
                type="number"
                min="0"
                step="0.01"
                :error="form.errors.temperature"
            />

            <FormInputField
                id="fry_time"
                v-model="form.fry_time"
                label="Waktu goreng (detik)"
                type="number"
                min="1"
                :error="form.errors.fry_time"
            />

            <FormSelectField
                id="result"
                v-model="form.result"
                label="Hasil"
                :options="results.map((result) => ({ value: result, label: result }))"
                placeholder="Pilih hasil"
                :error="form.errors.result"
            />
        </div>

        <FormTextareaField
            id="notes"
            v-model="form.notes"
            label="Catatan"
            placeholder="Catatan kualitas atau kondisi batch"
            :error="form.errors.notes"
        />

        <div class="flex flex-col-reverse gap-3 border-t border-emerald-100 pt-5 sm:flex-row sm:justify-end">
            <Button as-child variant="outline" class="rounded-xl border-emerald-200 bg-transparent">
                <Link :href="fryLogsIndex().url">Batal</Link>
            </Button>
            <Button type="submit" class="rounded-xl bg-emerald-600 text-white hover:bg-emerald-700" :disabled="form.processing">
                {{ form.processing ? 'Menyimpan...' : submitLabel }}
            </Button>
        </div>
    </form>
</template>
