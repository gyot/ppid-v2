<template>
    <nav aria-label="Breadcrumb" class="mb-6">
        <ol class="flex flex-wrap items-center gap-2 text-sm text-slate-500 dark:text-slate-300">
            <li v-for="(item, index) in items" :key="`${item.label}-${index}`" class="flex items-center gap-2">
                <RouterLink v-if="item.to && index !== items.length - 1" :to="item.to" class="transition hover:text-brand-blue">
                    {{ item.label }}
                </RouterLink>
                <span v-else class="font-medium text-brand-ink dark:text-white">{{ item.label }}</span>
                <span v-if="index !== items.length - 1">/</span>
            </li>
        </ol>
    </nav>
</template>

<script setup>
defineProps({
    items: { type: Array, default: () => [] },
});
</script>
