<template>
    <div class="surface-card p-6">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm font-medium text-slate-500 dark:text-slate-300">{{ label }}</p>
                <p class="mt-3 text-3xl font-semibold text-brand-ink dark:text-white">{{ value }}</p>
            </div>
            <div class="rounded-2xl bg-brand-blue/10 p-3 text-brand-blue">
                <component :is="icon" class="h-6 w-6" />
            </div>
        </div>
    </div>
</template>

<script setup>
defineProps({
    label: { type: String, required: true },
    value: { type: [String, Number], required: true },
    icon: { type: [Object, Function], required: true },
});
</script>
