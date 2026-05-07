<template>
    <header
        class="sticky top-0 z-40 transition-all duration-300"
        :class="scrolled ? 'border-b border-slate-200/70 bg-white/90 shadow-soft backdrop-blur dark:border-slate-800 dark:bg-slate-950/85' : 'bg-transparent'"
    >
        <div class="shell-container">
            <div class="flex items-center justify-between py-4">
                <RouterLink to="/" class="flex items-center gap-3">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-blue text-lg font-bold text-white shadow-soft">
                        P
                    </div>
                    <div class="max-w-[12rem]">
                        <p class="font-heading text-sm font-semibold text-brand-ink dark:text-white">PPID BPMP NTB</p>
                        <p class="text-xs text-slate-500 dark:text-slate-300">Portal Resmi Informasi Publik</p>
                    </div>
                </RouterLink>

                <nav class="hidden items-center gap-2 lg:flex">
                    <div v-for="item in navigation" :key="item.id || item.slug" class="relative">
                        <div v-if="item.children?.length" class="group relative">
                            <button class="rounded-2xl px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-brand-blue/5 hover:text-brand-blue dark:text-slate-100 dark:hover:bg-white/5">
                                {{ item.title }}
                            </button>
                            <div class="absolute left-0 top-full hidden w-[22rem] pt-3 group-hover:block">
                                <div class="surface-card overflow-hidden p-4">
                                    <div class="grid gap-3">
                                        <RouterLink
                                            v-for="child in item.children"
                                            :key="child.id || child.slug"
                                            :to="child.url"
                                            class="rounded-2xl border border-slate-100 bg-slate-50/80 px-4 py-3 text-sm transition hover:border-brand-blue/20 hover:bg-brand-blue/5 dark:border-slate-800 dark:bg-slate-900/60"
                                        >
                                            <p class="font-semibold text-brand-ink dark:text-white">{{ child.title }}</p>
                                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-300">Akses cepat halaman {{ child.title.toLowerCase() }}</p>
                                        </RouterLink>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <component
                            :is="item.type === 'external' ? 'a' : 'RouterLink'"
                            v-else
                            :to="item.type === 'external' ? null : item.url"
                            :href="item.type === 'external' ? item.url : null"
                            :target="item.target || null"
                            class="rounded-2xl px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-brand-blue/5 hover:text-brand-blue dark:text-slate-100 dark:hover:bg-white/5"
                        >
                            {{ item.title }}
                        </component>
                    </div>
                </nav>

                <div class="flex items-center gap-3">
                    <ThemeToggle />
                    <button
                        type="button"
                        class="inline-flex h-11 w-11 items-center justify-center rounded-2xl border border-slate-200 bg-white text-slate-700 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 lg:hidden"
                        @click="open = !open"
                    >
                        <Menu v-if="!open" class="h-5 w-5" />
                        <X v-else class="h-5 w-5" />
                    </button>
                </div>
            </div>

            <div v-if="open" class="pb-4 lg:hidden">
                <div class="surface-card p-4">
                    <div class="space-y-2">
                        <div v-for="item in navigation" :key="item.id || item.slug" class="rounded-2xl bg-slate-50/80 p-3 dark:bg-slate-900/70">
                            <component
                                :is="item.type === 'external' ? 'a' : 'RouterLink'"
                                :to="item.type === 'external' ? null : item.url"
                                :href="item.type === 'external' ? item.url : null"
                                :target="item.target || null"
                                class="block text-sm font-semibold text-brand-ink dark:text-white"
                            >
                                {{ item.title }}
                            </component>
                            <div v-if="item.children?.length" class="mt-2 space-y-2 border-l border-brand-blue/15 pl-3">
                                <RouterLink
                                    v-for="child in item.children"
                                    :key="child.id || child.slug"
                                    :to="child.url"
                                    class="block text-sm text-slate-600 dark:text-slate-300"
                                >
                                    {{ child.title }}
                                </RouterLink>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
</template>

<script setup>
import { onMounted, onUnmounted, ref } from 'vue';
import { Menu, X } from 'lucide-vue-next';
import ThemeToggle from '@/components/shared/ThemeToggle.vue';

defineProps({
    navigation: { type: Array, default: () => [] },
});

const open = ref(false);
const scrolled = ref(false);

const syncScroll = () => {
    scrolled.value = window.scrollY > 16;
};

onMounted(() => {
    syncScroll();
    window.addEventListener('scroll', syncScroll, { passive: true });
});

onUnmounted(() => window.removeEventListener('scroll', syncScroll));
</script>
