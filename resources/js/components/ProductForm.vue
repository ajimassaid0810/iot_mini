<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import FormInputField from '@/components/FormInputField.vue';
import { Button } from '@/components/ui/button';
import { index as productsIndex } from '@/routes/products';
import type { ProductRecord } from '@/types';
import type { RouteFormDefinition } from '@/wayfinder';

const props = defineProps<{
    product?: ProductRecord;
    route: RouteFormDefinition<'post'>;
    submitLabel: string;
}>();

const form = useForm({
    name: props.product?.name ?? '',
    price: props.product?.price ?? '',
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
            <FormInputField
                id="name"
                v-model="form.name"
                label="Nama produk"
                placeholder="Contoh: Kentang Goreng"
                :error="form.errors.name"
            />

            <FormInputField
                id="price"
                v-model="form.price"
                label="Harga"
                type="number"
                min="0"
                step="0.01"
                placeholder="12000"
                :error="form.errors.price"
            />
        </div>

        <div class="flex flex-col-reverse gap-3 border-t border-emerald-100 pt-5 sm:flex-row sm:justify-end">
            <Button as-child variant="outline" class="rounded-xl border-emerald-200 bg-transparent">
                <Link :href="productsIndex().url">Batal</Link>
            </Button>
            <Button type="submit" class="rounded-xl bg-emerald-600 text-white hover:bg-emerald-700" :disabled="form.processing">
                {{ form.processing ? 'Menyimpan...' : submitLabel }}
            </Button>
        </div>
    </form>
</template>
