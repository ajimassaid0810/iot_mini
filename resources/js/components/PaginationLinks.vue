<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ChevronLeft, ChevronRight } from 'lucide-vue-next';
import { Button } from '@/components/ui/button';
import type { PaginatedData } from '@/types';

defineProps<{
    paginator: PaginatedData<unknown>;
}>();
</script>

<template>
    <div class="flex flex-col gap-3 border-t border-emerald-100/70 px-6 py-4 text-sm text-muted-foreground md:flex-row md:items-center md:justify-between">
        <p>
            Menampilkan {{ paginator.from ?? 0 }}-{{ paginator.to ?? 0 }} dari
            {{ paginator.total }} data
        </p>

        <div class="flex items-center gap-2">
            <Button
                v-if="paginator.prev_page_url"
                as-child
                variant="outline"
                size="sm"
                class="rounded-xl border-emerald-200 bg-transparent"
            >
                <Link :href="paginator.prev_page_url">
                    <ChevronLeft class="size-4" />
                    Sebelumnya
                </Link>
            </Button>

            <span v-else class="rounded-xl border border-emerald-100 px-3 py-1.5 text-xs">
                Halaman {{ paginator.current_page }} / {{ paginator.last_page }}
            </span>

            <Button
                v-if="paginator.next_page_url"
                as-child
                variant="outline"
                size="sm"
                class="rounded-xl border-emerald-200 bg-transparent"
            >
                <Link :href="paginator.next_page_url">
                    Berikutnya
                    <ChevronRight class="size-4" />
                </Link>
            </Button>
        </div>
    </div>
</template>
