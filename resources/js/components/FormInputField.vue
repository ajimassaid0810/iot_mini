<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

defineProps<{
    id: string;
    label: string;
    type?: string;
    modelValue: string | number | null;
    error?: string;
    placeholder?: string;
    step?: string;
    min?: string | number;
}>();

const emit = defineEmits<{
    'update:modelValue': [value: string | number];
}>();
</script>

<template>
    <div class="space-y-2">
        <Label :for="id">{{ label }}</Label>
        <Input
            :id="id"
            :type="type ?? 'text'"
            :model-value="modelValue ?? ''"
            :placeholder="placeholder"
            :step="step"
            :min="min"
            class="h-11 rounded-xl border-emerald-100 bg-white"
            @update:model-value="emit('update:modelValue', $event)"
        />
        <InputError :message="error" />
    </div>
</template>
