<script setup lang="ts">
defineProps<{
    title: string;
    description?: string;
}>();
</script>

<template>
    <section class="overflow-hidden rounded-2xl border border-white/60 bg-white/95 shadow-sm shadow-emerald-950/5 ring-1 ring-emerald-100/60">
        <div class="flex flex-col gap-3 border-b border-emerald-100/70 px-6 py-5 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-lg font-semibold text-foreground">{{ title }}</h2>
                <p v-if="description" class="mt-1 text-sm text-muted-foreground">{{ description }}</p>
            </div>

            <div class="flex items-center gap-2">
                <slot name="actions" />
            </div>
        </div>

        <div class="overflow-x-auto">
            <slot />
        </div>
    </section>
</template>
