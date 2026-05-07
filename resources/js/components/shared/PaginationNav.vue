<template>
    <div v-if="meta" class="mt-8 flex flex-wrap items-center justify-between gap-4 rounded-3xl border border-slate-200 bg-white/90 px-5 py-4 shadow-soft dark:border-slate-800 dark:bg-slate-900/80">
        <p class="text-sm text-slate-500 dark:text-slate-300">
            Menampilkan {{ meta.from || 0 }} - {{ meta.to || 0 }} dari {{ meta.total || 0 }} data
        </p>
        <div class="flex items-center gap-2">
            <button
                type="button"
                class="rounded-2xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 transition hover:border-brand-blue hover:text-brand-blue disabled:cursor-not-allowed disabled:opacity-40 dark:border-slate-700 dark:text-slate-200"
                :disabled="!meta.prev_page_url"
                @click="$emit('change', meta.current_page - 1)"
            >
                Sebelumnya
            </button>
            <button
                type="button"
                class="rounded-2xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 transition hover:border-brand-blue hover:text-brand-blue disabled:cursor-not-allowed disabled:opacity-40 dark:border-slate-700 dark:text-slate-200"
                :disabled="!meta.next_page_url"
                @click="$emit('change', meta.current_page + 1)"
            >
                Berikutnya
            </button>
        </div>
    </div>
</template>

<script setup>
defineProps({
    meta: { type: Object, default: null },
});

defineEmits(['change']);
</script>
