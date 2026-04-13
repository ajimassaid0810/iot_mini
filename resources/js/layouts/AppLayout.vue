<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    Flame,
    LayoutDashboard,
    LogOut,
    Menu,
    Package,
    Settings2,
    ShoppingCart,
    X,
} from 'lucide-vue-next';
import { computed, ref } from 'vue';
import { Button } from '@/components/ui/button';
import { Toaster } from '@/components/ui/sonner';
import { dashboard, logout } from '@/routes';
import { index as fryLogsIndex } from '@/routes/fry-logs';
import { index as presetsIndex } from '@/routes/presets';
import { index as productsIndex } from '@/routes/products';
import { index as salesIndex } from '@/routes/sales';

const props = withDefaults(
    defineProps<{
        title?: string;
        description?: string;
    }>(),
    {
        title: 'Dashboard',
        description: '',
    },
);

const page = usePage();
const mobileSidebarOpen = ref(false);

const navigation = [
    { label: 'Dashboard', href: dashboard().url, icon: LayoutDashboard },
    { label: 'Products', href: productsIndex().url, icon: Package },
    { label: 'Presets', href: presetsIndex().url, icon: Settings2 },
    { label: 'Fry Logs', href: fryLogsIndex().url, icon: Flame },
    { label: 'Sales', href: salesIndex().url, icon: ShoppingCart },
];

const currentPath = computed(() => page.url.split('?')[0]);

const isActive = (href: string) => {
    if (href === dashboard().url) {
        return currentPath.value === href;
    }

    return currentPath.value.startsWith(href);
};
</script>

<template>
    <div class="min-h-screen bg-[radial-gradient(circle_at_top_left,_rgba(16,185,129,0.16),_transparent_28%),linear-gradient(180deg,_#f6fbf8_0%,_#f8fafc_65%,_#edf7f0_100%)]">
        <div
            v-if="mobileSidebarOpen"
            class="fixed inset-0 z-40 bg-slate-950/35 backdrop-blur-sm lg:hidden"
            @click="mobileSidebarOpen = false"
        />

        <div class="mx-auto flex min-h-screen max-w-[1600px]">
            <aside
                class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col border-r border-white/60 bg-slate-950 px-5 py-6 text-white shadow-2xl shadow-slate-950/20 transition-transform duration-200 lg:sticky lg:translate-x-0"
                :class="mobileSidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            >
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.32em] text-emerald-300">
                            IoT Fry Report
                        </p>
                        <h1 class="mt-2 text-xl font-semibold tracking-tight text-white">
                            Smart Fry Dashboard
                        </h1>
                    </div>

                    <button
                        type="button"
                        class="inline-flex rounded-xl border border-white/10 p-2 text-slate-300 lg:hidden"
                        @click="mobileSidebarOpen = false"
                    >
                        <X class="size-5" />
                    </button>
                </div>

                <div class="mt-8 rounded-2xl border border-white/10 bg-white/5 p-4">
                    <p class="text-sm font-medium text-white">
                        {{ page.props.auth.user?.name }}
                    </p>
                    <p class="mt-1 text-sm text-slate-300">
                        {{ page.props.auth.user?.email }}
                    </p>
                    <p class="mt-3 text-xs leading-5 text-slate-400">
                        Panel ini difokuskan untuk pemantauan batch penggorengan sederhana, preset suhu, dan omzet harian.
                    </p>
                </div>

                <nav class="mt-8 flex-1 space-y-2">
                    <Link
                        v-for="item in navigation"
                        :key="item.href"
                        :href="item.href"
                        class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium transition"
                        :class="
                            isActive(item.href)
                                ? 'bg-emerald-500 text-white shadow-lg shadow-emerald-500/20'
                                : 'text-slate-300 hover:bg-white/8 hover:text-white'
                        "
                        @click="mobileSidebarOpen = false"
                    >
                        <component :is="item.icon" class="size-4" />
                        {{ item.label }}
                    </Link>
                </nav>

                <Link
                    :href="logout().url"
                    method="post"
                    as="button"
                    class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-medium text-slate-200 transition hover:bg-white/10"
                >
                    <LogOut class="size-4" />
                    Logout
                </Link>
            </aside>

            <div class="flex min-w-0 flex-1 flex-col">
                <header class="sticky top-0 z-30 border-b border-white/60 bg-white/75 backdrop-blur-xl">
                    <div class="flex items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
                        <div class="flex min-w-0 items-center gap-3">
                            <Button
                                type="button"
                                variant="outline"
                                size="icon"
                                class="rounded-xl border-emerald-200 bg-white lg:hidden"
                                @click="mobileSidebarOpen = true"
                            >
                                <Menu class="size-5" />
                            </Button>

                            <div class="min-w-0">
                                <p class="truncate text-lg font-semibold tracking-tight text-foreground">
                                    {{ props.title }}
                                </p>
                                <p
                                    v-if="props.description"
                                    class="truncate text-sm text-muted-foreground"
                                >
                                    {{ props.description }}
                                </p>
                            </div>
                        </div>

                        <div class="hidden rounded-2xl border border-emerald-100 bg-emerald-50/80 px-4 py-2 text-right md:block">
                            <p class="text-xs font-semibold uppercase tracking-[0.25em] text-emerald-700">
                                Operator aktif
                            </p>
                            <p class="mt-1 text-sm font-medium text-emerald-950">
                                {{ page.props.auth.user?.name }}
                            </p>
                        </div>
                    </div>
                </header>

                <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
                    <slot />
                </main>
            </div>
        </div>

        <Toaster />
    </div>
</template>
