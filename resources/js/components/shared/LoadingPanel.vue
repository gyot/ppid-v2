<template>
    <div class="surface-card p-8 text-center text-slate-500 dark:text-slate-300">
        <div class="mx-auto h-10 w-10 animate-spin rounded-full border-4 border-brand-blue/20 border-t-brand-blue"></div>
        <p class="mt-4 text-sm">{{ label }}</p>
    </div>
</template>

<script setup>
defineProps({
    label: { type: String, default: 'Memuat data...' },
});
</script>
