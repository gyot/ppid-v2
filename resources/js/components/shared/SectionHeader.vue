<template>
    <div class="mb-8 max-w-3xl">
        <span v-if="kicker" class="section-kicker">{{ kicker }}</span>
        <h2 class="text-3xl font-semibold sm:text-4xl">{{ title }}</h2>
        <p v-if="description" class="mt-3 text-base leading-7 text-slate-600 dark:text-slate-300">
            {{ description }}
        </p>
    </div>
</template>

<script setup>
defineProps({
    kicker: { type: String, default: '' },
    title: { type: String, required: true },
    description: { type: String, default: '' },
});
</script>
