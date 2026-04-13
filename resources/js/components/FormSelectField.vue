<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Label } from '@/components/ui/label';

defineProps<{
    id: string;
    label: string;
    modelValue: string | number | null;
    options: Array<{ id?: string | number; value?: string | number; name?: string; label?: string }>;
    error?: string;
    placeholder?: string;
}>();

const emit = defineEmits<{
    'update:modelValue': [value: string];
}>();
</script>

<template>
    <div class="space-y-2">
        <Label :for="id">{{ label }}</Label>
        <select
            :id="id"
            :value="modelValue ?? ''"
            class="flex h-11 w-full rounded-xl border border-emerald-100 bg-white px-3 text-sm text-foreground shadow-xs outline-none transition focus:border-emerald-400 focus:ring-3 focus:ring-emerald-100"
            @change="emit('update:modelValue', ($event.target as HTMLSelectElement).value)"
        >
            <option value="">{{ placeholder ?? 'Pilih salah satu' }}</option>
            <option
                v-for="option in options"
                :key="option.id ?? option.value"
                :value="option.id ?? option.value"
            >
                {{ option.name ?? option.label }}
            </option>
        </select>
        <InputError :message="error" />
    </div>
</template>
