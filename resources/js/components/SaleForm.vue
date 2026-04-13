<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import { Minus, Plus } from 'lucide-vue-next';
import { computed } from 'vue';
import FormInputField from '@/components/FormInputField.vue';
import FormSelectField from '@/components/FormSelectField.vue';
import FormTextareaField from '@/components/FormTextareaField.vue';
import { Button } from '@/components/ui/button';
import { index as salesIndex } from '@/routes/sales';
import type { ProductOption, SaleItemForm, SaleRecord } from '@/types';
import type { RouteFormDefinition } from '@/wayfinder';

const props = defineProps<{
    sale?: SaleRecord;
    products: ProductOption[];
    route: RouteFormDefinition<'post'>;
    submitLabel: string;
}>();

const initialItems =
    props.sale?.sale_items?.map((item) => ({
        product_id: item.product_id,
        qty: item.qty,
        price: item.price,
    })) ?? [{ product_id: null, qty: 1, price: null }];

const form = useForm<{
    sale_date: string;
    notes: string;
    sale_items: SaleItemForm[];
}>({
    sale_date: props.sale?.sale_date ?? '',
    notes: props.sale?.notes ?? '',
    sale_items: initialItems,
});

const currency = new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0,
});

const subtotal = (item: SaleItemForm) =>
    Number(item.qty ?? 0) * Number(item.price ?? 0);

const totalAmount = computed(() =>
    form.sale_items.reduce((sum, item) => sum + subtotal(item), 0),
);

const addItem = () => {
    form.sale_items.push({
        product_id: null,
        qty: 1,
        price: null,
    });
};

const removeItem = (index: number) => {
    if (form.sale_items.length === 1) {
        return;
    }

    form.sale_items.splice(index, 1);
};

const updateProduct = (index: number, value: string) => {
    const selected = props.products.find(
        (product) => String(product.id) === value,
    );

    form.sale_items[index].product_id = value ? Number(value) : null;

    if (selected) {
        form.sale_items[index].price = selected.price ?? 0;
    }
};

const submit = () => {
    form
        .transform((data) => ({
            sale_date: data.sale_date,
            notes: data.notes,
            sale_items: data.sale_items.map((item) => ({
                product_id: item.product_id,
                qty: item.qty,
                price: item.price,
            })),
        }))
        .submit(props.route.method, props.route.action);
};
</script>

<template>
    <form class="space-y-6" @submit.prevent="submit">
        <div class="grid gap-5 rounded-2xl border border-white/60 bg-white/95 p-6 shadow-sm shadow-emerald-950/5 ring-1 ring-emerald-100/60 md:grid-cols-2">
            <FormInputField
                id="sale_date"
                v-model="form.sale_date"
                label="Tanggal penjualan"
                type="date"
                :error="form.errors.sale_date"
            />

            <div class="rounded-2xl border border-emerald-100 bg-emerald-50/70 px-4 py-3">
                <p class="text-sm font-medium text-emerald-900">Total otomatis</p>
                <p class="mt-2 text-2xl font-semibold text-emerald-900">
                    {{ currency.format(totalAmount) }}
                </p>
                <p class="mt-1 text-xs text-emerald-700">Subtotal dan omzet dihitung dari item penjualan.</p>
            </div>

            <div class="md:col-span-2">
                <FormTextareaField
                    id="notes"
                    v-model="form.notes"
                    label="Catatan"
                    placeholder="Catatan transaksi jika diperlukan"
                    :error="form.errors.notes"
                />
            </div>
        </div>

        <div class="rounded-2xl border border-white/60 bg-white/95 shadow-sm shadow-emerald-950/5 ring-1 ring-emerald-100/60">
            <div class="flex flex-col gap-3 border-b border-emerald-100/70 px-6 py-5 md:flex-row md:items-center md:justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-foreground">Item penjualan</h2>
                    <p class="text-sm text-muted-foreground">Tambahkan beberapa produk dalam satu transaksi.</p>
                </div>

                <Button type="button" variant="outline" class="rounded-xl border-emerald-200 bg-transparent" @click="addItem">
                    <Plus class="size-4" />
                    Tambah item
                </Button>
            </div>

            <div class="space-y-4 px-6 py-5">
                <div
                    v-for="(item, index) in form.sale_items"
                    :key="index"
                    class="grid gap-4 rounded-2xl border border-emerald-100 bg-emerald-50/40 p-4 md:grid-cols-[2fr_1fr_1fr_auto]"
                >
                    <FormSelectField
                        :id="`sale_item_product_${index}`"
                        :model-value="item.product_id"
                        label="Produk"
                        :options="products"
                        placeholder="Pilih produk"
                        :error="form.errors[`sale_items.${index}.product_id`]"
                        @update:model-value="updateProduct(index, $event)"
                    />

                    <FormInputField
                        :id="`sale_item_qty_${index}`"
                        v-model="item.qty"
                        label="Qty"
                        type="number"
                        min="1"
                        :error="form.errors[`sale_items.${index}.qty`]"
                    />

                    <FormInputField
                        :id="`sale_item_price_${index}`"
                        v-model="item.price"
                        label="Harga"
                        type="number"
                        min="0"
                        step="0.01"
                        :error="form.errors[`sale_items.${index}.price`]"
                    />

                    <div class="flex items-end justify-between gap-3 md:flex-col md:items-stretch">
                        <div class="rounded-xl border border-emerald-100 bg-white px-4 py-3">
                            <p class="text-xs font-medium uppercase tracking-wide text-muted-foreground">Subtotal</p>
                            <p class="mt-1 text-sm font-semibold text-foreground">
                                {{ currency.format(subtotal(item)) }}
                            </p>
                        </div>

                        <Button
                            type="button"
                            variant="outline"
                            size="icon"
                            class="rounded-xl border-rose-200 text-rose-600 hover:bg-rose-50 hover:text-rose-700"
                            :disabled="form.sale_items.length === 1"
                            @click="removeItem(index)"
                        >
                            <Minus class="size-4" />
                        </Button>
                    </div>
                </div>

                <p v-if="form.errors.sale_items" class="text-sm text-red-600">
                    {{ form.errors.sale_items }}
                </p>
            </div>
        </div>

        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
            <Button as-child variant="outline" class="rounded-xl border-emerald-200 bg-transparent">
                <Link :href="salesIndex().url">Batal</Link>
            </Button>
            <Button type="submit" class="rounded-xl bg-emerald-600 text-white hover:bg-emerald-700" :disabled="form.processing">
                {{ form.processing ? 'Menyimpan...' : submitLabel }}
            </Button>
        </div>
    </form>
</template>
