<script setup lang="ts">
import { computed } from 'vue';

const props = defineProps<{
    value: string;
}>();

const classes = computed(() => {
    switch (props.value) {
        case 'good':
            return 'bg-emerald-100 text-emerald-800';
        case 'overcooked':
            return 'bg-amber-100 text-amber-800';
        case 'undercooked':
            return 'bg-sky-100 text-sky-800';
        case 'failed':
            return 'bg-rose-100 text-rose-800';
        case 'high':
            return 'bg-rose-100 text-rose-700';
        case 'medium':
            return 'bg-amber-100 text-amber-700';
        default:
            return 'bg-emerald-100 text-emerald-700';
    }
});

const label = computed(() => props.value.replace('_', ' '));
</script>

<template>
    <span
        class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium capitalize"
        :class="classes"
    >
        {{ label }}
    </span>
</template>
