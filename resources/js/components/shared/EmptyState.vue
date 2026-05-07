<template>
    <div class="surface-card p-8 text-center">
        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-3xl bg-brand-blue/10 text-brand-blue">
            <component :is="icon" class="h-8 w-8" />
        </div>
        <h3 class="mt-4 text-lg font-semibold">{{ title }}</h3>
        <p class="mt-2 text-sm text-slate-500 dark:text-slate-300">{{ description }}</p>
    </div>
</template>

<script setup>
import { FileSearch } from 'lucide-vue-next';

defineProps({
    title: { type: String, default: 'Belum ada data' },
    description: { type: String, default: 'Konten akan muncul di sini setelah tersedia.' },
    icon: { type: [Object, Function], default: () => FileSearch },
});
</script>
