<script setup lang="ts">
defineProps<{
    label: string;
    value: string;
    hint?: string;
}>();
</script>

<template>
    <div class="rounded-2xl border border-white/60 bg-white/90 p-5 shadow-sm shadow-emerald-950/5 ring-1 ring-emerald-100/60 backdrop-blur">
        <p class="text-sm font-medium text-muted-foreground">{{ label }}</p>
        <p class="mt-3 text-2xl font-semibold tracking-tight text-foreground">{{ value }}</p>
        <p v-if="hint" class="mt-2 text-xs text-emerald-700">{{ hint }}</p>
    </div>
</template>
