<template>
    <button
        type="button"
        class="inline-flex h-11 w-11 items-center justify-center rounded-2xl border border-slate-200 bg-white text-slate-700 transition hover:-translate-y-0.5 hover:border-brand-blue/40 hover:text-brand-blue dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100"
        @click="theme.toggle()"
    >
        <Sun v-if="theme.mode === 'dark'" class="h-5 w-5" />
        <MoonStar v-else class="h-5 w-5" />
    </button>
</template>

<script setup>
import { MoonStar, Sun } from 'lucide-vue-next';
import { useThemeStore } from '@/stores/theme';

const theme = useThemeStore();
</script>
