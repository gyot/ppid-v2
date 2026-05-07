<template>
    <article class="surface-card overflow-hidden">
        <div class="aspect-[16/10] overflow-hidden bg-gradient-to-br from-brand-blue/10 to-brand-yellow/10">
            <img
                v-if="post.featured_image?.thumbnail_url || post.featured_image?.url"
                :src="post.featured_image?.thumbnail_url || post.featured_image?.url"
                :alt="post.title"
                class="h-full w-full object-cover transition duration-500 hover:scale-105"
                loading="lazy"
            >
            <div v-else class="grid-pattern flex h-full items-center justify-center">
                <span class="font-heading text-lg font-semibold text-brand-blue/80">PPID BPMP NTB</span>
            </div>
        </div>
        <div class="p-6">
            <div class="flex flex-wrap items-center gap-3 text-xs font-semibold uppercase tracking-[0.18em] text-brand-blue">
                <span>{{ post.category?.name || 'Publikasi' }}</span>
                <span class="h-1 w-1 rounded-full bg-brand-yellow"></span>
                <span>{{ formatDate(post.published_at || post.created_at) }}</span>
            </div>
            <h3 class="mt-4 text-xl font-semibold">{{ post.title }}</h3>
            <p class="mt-3 text-sm leading-7 text-slate-600 dark:text-slate-300">{{ post.excerpt }}</p>
            <RouterLink
                :to="`/berita/${post.slug}`"
                class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-brand-blue transition hover:gap-3"
            >
                Baca selengkapnya
                <ArrowRight class="h-4 w-4" />
            </RouterLink>
        </div>
    </article>
</template>

<script setup>
import { ArrowRight } from 'lucide-vue-next';

defineProps({
    post: { type: Object, required: true },
});

const formatDate = (value) =>
    value ? new Date(value).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) : '-';
</script>
