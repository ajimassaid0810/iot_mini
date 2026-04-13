<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import FormInputField from '@/components/FormInputField.vue';
import FormSelectField from '@/components/FormSelectField.vue';
import { Button } from '@/components/ui/button';
import { index as presetsIndex } from '@/routes/presets';
import type { PresetRecord, ProductOption } from '@/types';
import type { RouteFormDefinition } from '@/wayfinder';

const props = defineProps<{
    preset?: PresetRecord;
    products: ProductOption[];
    flameLevels: string[];
    route: RouteFormDefinition<'post'>;
    submitLabel: string;
}>();

const form = useForm({
    product_id: props.preset?.product_id ?? '',
    name: props.preset?.name ?? '',
    min_temp: props.preset?.min_temp ?? '',
    max_temp: props.preset?.max_temp ?? '',
    target_temp: props.preset?.target_temp ?? '',
    flame_level: props.preset?.flame_level ?? '',
    fry_time: props.preset?.fry_time ?? '',
});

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
            <FormSelectField
                id="product_id"
                v-model="form.product_id"
                label="Produk"
                :options="products"
                placeholder="Pilih produk"
                :error="form.errors.product_id"
            />

            <FormInputField
                id="name"
                v-model="form.name"
                label="Nama preset"
                placeholder="Contoh: Kentang Standar"
                :error="form.errors.name"
            />

            <FormInputField
                id="min_temp"
                v-model="form.min_temp"
                label="Suhu minimum"
                type="number"
                min="0"
                step="0.01"
                :error="form.errors.min_temp"
            />

            <FormInputField
                id="max_temp"
                v-model="form.max_temp"
                label="Suhu maksimum"
                type="number"
                min="0"
                step="0.01"
                :error="form.errors.max_temp"
            />

            <FormInputField
                id="target_temp"
                v-model="form.target_temp"
                label="Suhu target"
                type="number"
                min="0"
                step="0.01"
                :error="form.errors.target_temp"
            />

            <FormSelectField
                id="flame_level"
                v-model="form.flame_level"
                label="Level api"
                :options="flameLevels.map((level) => ({ value: level, label: level }))"
                placeholder="Pilih level api"
                :error="form.errors.flame_level"
            />

            <FormInputField
                id="fry_time"
                v-model="form.fry_time"
                label="Waktu goreng (detik)"
                type="number"
                min="1"
                :error="form.errors.fry_time"
            />
        </div>

        <div class="flex flex-col-reverse gap-3 border-t border-emerald-100 pt-5 sm:flex-row sm:justify-end">
            <Button as-child variant="outline" class="rounded-xl border-emerald-200 bg-transparent">
                <Link :href="presetsIndex().url">Batal</Link>
            </Button>
            <Button type="submit" class="rounded-xl bg-emerald-600 text-white hover:bg-emerald-700" :disabled="form.processing">
                {{ form.processing ? 'Menyimpan...' : submitLabel }}
            </Button>
        </div>
    </form>
</template>
