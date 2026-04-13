<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Label } from '@/components/ui/label';

defineProps<{
    id: string;
    label: string;
    modelValue: string | null;
    error?: string;
    placeholder?: string;
    rows?: number;
}>();

const emit = defineEmits<{
    'update:modelValue': [value: string];
}>();
</script>

<template>
    <div class="space-y-2">
        <Label :for="id">{{ label }}</Label>
        <textarea
            :id="id"
            :value="modelValue ?? ''"
            :rows="rows ?? 4"
            :placeholder="placeholder"
            class="flex w-full rounded-xl border border-emerald-100 bg-white px-3 py-3 text-sm text-foreground shadow-xs outline-none transition focus:border-emerald-400 focus:ring-3 focus:ring-emerald-100"
            @input="emit('update:modelValue', ($event.target as HTMLTextAreaElement).value)"
        />
        <InputError :message="error" />
    </div>
</template>
