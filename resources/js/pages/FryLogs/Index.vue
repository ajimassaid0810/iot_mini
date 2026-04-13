<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import AppPageHeader from '@/components/AppPageHeader.vue';
import DataTableCard from '@/components/DataTableCard.vue';
import PaginationLinks from '@/components/PaginationLinks.vue';
import ResultBadge from '@/components/ResultBadge.vue';
import { Button } from '@/components/ui/button';
import { create, destroy, edit } from '@/routes/fry-logs';
import type { FryLogRecord, PaginatedData } from '@/types';

defineOptions({
    layout: {
        title: 'Fry Logs',
        description: 'Catat setiap batch penggorengan lengkap dengan preset, suhu, dan hasil akhir.',
    },
});

defineProps<{
    fryLogs: PaginatedData<FryLogRecord>;
}>();

const remove = (fryLog: FryLogRecord) => {
    if (!window.confirm(`Hapus fry log tanggal ${fryLog.fry_date}?`)) {
        return;
    }

    router.delete(destroy.url(fryLog.id));
};

const secondsToText = (seconds: number) =>
    `${Math.floor(seconds / 60)}m ${seconds % 60}s`;
</script>

<template>
    <Head title="Fry Logs" />

    <div class="space-y-6">
        <AppPageHeader
            title="Fry Logs"
            description="Monitoring batch penggorengan terbaru untuk evaluasi kualitas dan stabilitas proses."
        >
            <template #actions>
                <Button as-child class="rounded-xl bg-emerald-600 text-white hover:bg-emerald-700">
                    <Link :href="create().url">Tambah fry log</Link>
                </Button>
            </template>
        </AppPageHeader>

        <DataTableCard title="Riwayat penggorengan" description="Kolom utama menampilkan tanggal, produk, preset, qty, suhu, waktu, dan hasil.">
            <table class="min-w-full divide-y divide-emerald-100 text-sm">
                <thead class="bg-emerald-50/70 text-left text-xs uppercase tracking-[0.18em] text-emerald-700">
                    <tr>
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">Produk</th>
                        <th class="px-6 py-4">Preset</th>
                        <th class="px-6 py-4">Qty</th>
                        <th class="px-6 py-4">Suhu</th>
                        <th class="px-6 py-4">Waktu</th>
                        <th class="px-6 py-4">Hasil</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-emerald-100/80 bg-white">
                    <tr v-for="fryLog in fryLogs.data" :key="fryLog.id" class="hover:bg-emerald-50/40">
                        <td class="px-6 py-4 font-medium text-foreground">{{ fryLog.fry_date }}</td>
                        <td class="px-6 py-4">{{ fryLog.product }}</td>
                        <td class="px-6 py-4 text-muted-foreground">{{ fryLog.preset }}</td>
                        <td class="px-6 py-4">{{ fryLog.qty }}</td>
                        <td class="px-6 py-4">{{ fryLog.temperature.toFixed(1) }}°C</td>
                        <td class="px-6 py-4">{{ secondsToText(fryLog.fry_time) }}</td>
                        <td class="px-6 py-4">
                            <ResultBadge :value="fryLog.result" />
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex justify-end gap-2">
                                <Button as-child variant="outline" size="sm" class="rounded-xl border-emerald-200 bg-transparent">
                                    <Link :href="edit(fryLog.id).url">Edit</Link>
                                </Button>
                                <Button
                                    type="button"
                                    variant="outline"
                                    size="sm"
                                    class="rounded-xl border-rose-200 text-rose-600 hover:bg-rose-50 hover:text-rose-700"
                                    @click="remove(fryLog)"
                                >
                                    Hapus
                                </Button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>

            <PaginationLinks :paginator="fryLogs" />
        </DataTableCard>
    </div>
</template>
