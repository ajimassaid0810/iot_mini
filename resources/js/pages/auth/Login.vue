<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { LockKeyhole, Mail } from 'lucide-vue-next';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { store } from '@/routes/login';

defineOptions({
    layout: {
        title: 'Login Dashboard',
        description: 'Masuk menggunakan email dan password untuk mengakses dashboard laporan IoT penggorengan.',
    },
});

defineProps<{
    status?: string;
}>();

const form = useForm({
    email: 'admin@example.com',
    password: 'password',
    remember: true,
});

const submit = () => {
    form.submit(store().method, store().url, {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <Head title="Login" />

    <div
        v-if="status"
        class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700"
    >
        {{ status }}
    </div>

    <form
        class="space-y-6 rounded-[28px] border border-white/70 bg-white/90 p-6 shadow-xl shadow-emerald-950/8 ring-1 ring-emerald-100/70 sm:p-8"
        @submit.prevent="submit"
    >
        <div class="space-y-4">
            <div class="space-y-2">
                <Label for="email">Email</Label>
                <div class="relative">
                    <Mail class="pointer-events-none absolute left-4 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" />
                    <Input
                        id="email"
                        v-model="form.email"
                        type="email"
                        required
                        autofocus
                        autocomplete="email"
                        placeholder="admin@example.com"
                        class="h-12 rounded-2xl border-emerald-100 bg-white pl-11"
                    />
                </div>
                <InputError :message="form.errors.email" />
            </div>

            <div class="space-y-2">
                <Label for="password">Password</Label>
                <div class="relative">
                    <LockKeyhole class="pointer-events-none absolute left-4 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" />
                    <Input
                        id="password"
                        v-model="form.password"
                        type="password"
                        required
                        autocomplete="current-password"
                        placeholder="password"
                        class="h-12 rounded-2xl border-emerald-100 bg-white pl-11"
                    />
                </div>
                <InputError :message="form.errors.password" />
            </div>

            <label class="flex items-center gap-3 rounded-2xl border border-emerald-100 bg-emerald-50/70 px-4 py-3 text-sm text-emerald-900">
                <input
                    v-model="form.remember"
                    type="checkbox"
                    class="size-4 rounded border-emerald-300 text-emerald-600 focus:ring-emerald-500"
                />
                Tetap masuk di perangkat ini
            </label>

            <Button
                type="submit"
                class="h-12 w-full rounded-2xl bg-emerald-600 text-white hover:bg-emerald-700"
                :disabled="form.processing"
            >
                {{ form.processing ? 'Memproses...' : 'Masuk ke dashboard' }}
            </Button>
        </div>

        <div class="rounded-2xl border border-dashed border-emerald-200 bg-emerald-50/60 px-4 py-3 text-sm text-emerald-800">
            <p class="font-medium">Akun demo awal</p>
            <p class="mt-1">Email: <span class="font-semibold">admin@example.com</span></p>
            <p>Password: <span class="font-semibold">password</span></p>
        </div>
    </form>
</template>
