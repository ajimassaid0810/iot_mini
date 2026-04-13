<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowRight } from 'lucide-vue-next';
import { login } from '@/routes';

defineProps<{
    title?: string;
    description?: string;
}>();
</script>

<template>
    <div class="min-h-screen bg-[radial-gradient(circle_at_top_left,_rgba(16,185,129,0.18),_transparent_30%),linear-gradient(135deg,_#f4fbf7_0%,_#f8fafc_48%,_#ecfdf5_100%)] px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto grid min-h-[calc(100vh-4rem)] max-w-6xl overflow-hidden rounded-[32px] border border-white/60 bg-white/70 shadow-2xl shadow-emerald-950/10 backdrop-blur-xl lg:grid-cols-[1.05fr_0.95fr]">
            <div class="relative hidden overflow-hidden bg-slate-950 px-10 py-12 text-white lg:flex lg:flex-col lg:justify-between">
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(52,211,153,0.32),_transparent_28%),radial-gradient(circle_at_bottom_left,_rgba(16,185,129,0.22),_transparent_34%)]" />

                <div class="relative">
                    <Link :href="login().url" class="inline-flex items-center gap-3">
                        <span class="inline-flex size-11 items-center justify-center rounded-2xl bg-emerald-500/20 text-lg font-semibold text-emerald-200">
                            IF
                        </span>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.32em] text-emerald-300">
                                IoT Fry Report
                            </p>
                            <p class="mt-1 text-lg font-semibold text-white">Laravel + Vue 3 + Inertia</p>
                        </div>
                    </Link>

                    <div class="mt-16 max-w-md space-y-6">
                        <span class="inline-flex rounded-full border border-emerald-400/30 bg-emerald-400/10 px-3 py-1 text-xs font-medium text-emerald-200">
                            Modern admin interface
                        </span>
                        <h2 class="text-4xl font-semibold tracking-tight text-white">
                            Pantau proses penggorengan dan penjualan dari satu dashboard yang rapi.
                        </h2>
                        <p class="text-base leading-7 text-slate-300">
                            Fokus pada data penting: produk, preset suhu, histori batch, dan omzet. Antarmuka dibuat ringan, responsif, dan nyaman dipakai sehari-hari.
                        </p>
                    </div>
                </div>

                <div class="relative grid gap-4">
                    <div class="rounded-3xl border border-white/10 bg-white/8 p-5 backdrop-blur">
                        <p class="text-sm font-medium text-white">Ringkasan modul utama</p>
                        <div class="mt-4 grid gap-3 text-sm text-slate-300">
                            <div class="flex items-center justify-between rounded-2xl bg-white/5 px-4 py-3">
                                <span>Monitoring fry logs</span>
                                <ArrowRight class="size-4 text-emerald-300" />
                            </div>
                            <div class="flex items-center justify-between rounded-2xl bg-white/5 px-4 py-3">
                                <span>Preset suhu & api</span>
                                <ArrowRight class="size-4 text-emerald-300" />
                            </div>
                            <div class="flex items-center justify-between rounded-2xl bg-white/5 px-4 py-3">
                                <span>Rekap sales sederhana</span>
                                <ArrowRight class="size-4 text-emerald-300" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-center px-6 py-10 sm:px-10">
                <div class="w-full max-w-md space-y-8">
                    <div class="space-y-3">
                        <p class="text-xs font-semibold uppercase tracking-[0.32em] text-emerald-700 lg:hidden">
                            IoT Fry Report
                        </p>
                        <h1 class="text-3xl font-semibold tracking-tight text-foreground">
                            {{ title }}
                        </h1>
                        <p class="text-sm leading-6 text-muted-foreground">
                            {{ description }}
                        </p>
                    </div>

                    <slot />
                </div>
            </div>
        </div>
    </div>
</template>
