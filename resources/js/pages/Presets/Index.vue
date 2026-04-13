<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import AppPageHeader from '@/components/AppPageHeader.vue';
import DataTableCard from '@/components/DataTableCard.vue';
import PaginationLinks from '@/components/PaginationLinks.vue';
import ResultBadge from '@/components/ResultBadge.vue';
import { Button } from '@/components/ui/button';
import { create, destroy, edit } from '@/routes/presets';
import type { PaginatedData, PresetRecord } from '@/types';

defineOptions({
    layout: {
        title: 'Presets',
        description: 'Atur preset suhu, waktu, dan level api untuk setiap produk.',
    },
});

defineProps<{
    presets: PaginatedData<PresetRecord>;
}>();

const remove = (preset: PresetRecord) => {
    if (!window.confirm(`Hapus preset "${preset.name}"?`)) {
        return;
    }

    router.delete(destroy.url(preset.id));
};
</script>

<template>
    <Head title="Presets" />

    <div class="space-y-6">
        <AppPageHeader
            title="Presets"
            description="Preset membantu operator menjaga konsistensi suhu dan waktu goreng."
        >
            <template #actions>
                <Button as-child class="rounded-xl bg-emerald-600 text-white hover:bg-emerald-700">
                    <Link :href="create().url">Tambah preset</Link>
                </Button>
            </template>
        </AppPageHeader>

        <DataTableCard title="Daftar preset" description="Setiap preset dikaitkan langsung ke produk yang dipakai.">
            <table class="min-w-full divide-y divide-emerald-100 text-sm">
                <thead class="bg-emerald-50/70 text-left text-xs uppercase tracking-[0.18em] text-emerald-700">
                    <tr>
                        <th class="px-6 py-4">Produk</th>
                        <th class="px-6 py-4">Preset</th>
                        <th class="px-6 py-4">Rentang suhu</th>
                        <th class="px-6 py-4">Target</th>
                        <th class="px-6 py-4">Api</th>
                        <th class="px-6 py-4">Waktu</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-emerald-100/80 bg-white">
                    <tr v-for="preset in presets.data" :key="preset.id" class="hover:bg-emerald-50/40">
                        <td class="px-6 py-4 font-medium text-foreground">{{ preset.product }}</td>
                        <td class="px-6 py-4">{{ preset.name }}</td>
                        <td class="px-6 py-4 text-muted-foreground">
                            {{ preset.min_temp }}°C - {{ preset.max_temp }}°C
                        </td>
                        <td class="px-6 py-4">{{ preset.target_temp }}°C</td>
                        <td class="px-6 py-4">
                            <ResultBadge :value="preset.flame_level" />
                        </td>
                        <td class="px-6 py-4">{{ preset.fry_time }} detik</td>
                        <td class="px-6 py-4">
                            <div class="flex justify-end gap-2">
                                <Button as-child variant="outline" size="sm" class="rounded-xl border-emerald-200 bg-transparent">
                                    <Link :href="edit(preset.id).url">Edit</Link>
                                </Button>
                                <Button
                                    type="button"
                                    variant="outline"
                                    size="sm"
                                    class="rounded-xl border-rose-200 text-rose-600 hover:bg-rose-50 hover:text-rose-700"
                                    @click="remove(preset)"
                                >
                                    Hapus
                                </Button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>

            <PaginationLinks :paginator="presets" />
        </DataTableCard>
    </div>
</template>
