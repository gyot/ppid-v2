<template>
    <RouterLink :to="service.url" class="surface-card group block p-6 transition hover:-translate-y-1">
        <div class="inline-flex rounded-2xl bg-brand-yellow/15 px-3 py-2 text-xs font-semibold uppercase tracking-[0.18em] text-brand-yellow">
            Layanan
        </div>
        <h3 class="mt-4 text-xl font-semibold transition group-hover:text-brand-blue">{{ service.title }}</h3>
        <p class="mt-3 text-sm leading-7 text-slate-600 dark:text-slate-300">{{ service.description }}</p>
    </RouterLink>
</template>

<script setup>
defineProps({
    service: { type: Object, required: true },
});
</script>
