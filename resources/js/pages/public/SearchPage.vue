<template>
    <div class="shell-container section-frame">
        <BreadcrumbTrail :items="[{ label: 'Beranda', to: '/' }, { label: 'Pencarian' }]" />
        <SectionHeader
            kicker="Pencarian"
            title="Cari informasi publik"
            description="Telusuri artikel, halaman, dan dokumen publik dari satu tempat."
        />

        <div class="surface-card p-5">
            <div class="grid gap-4 lg:grid-cols-[1fr_auto]">
                <input v-model="query" type="search" placeholder="Ketik kata kunci..." class="rounded-2xl border-slate-200 bg-slate-50 text-sm dark:border-slate-700 dark:bg-slate-950" @keyup.enter="search">
                <button class="rounded-2xl bg-brand-blue px-5 py-3 text-sm font-semibold text-white" @click="search">Cari</button>
            </div>
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-3">
            <section class="surface-card p-6">
                <h3 class="font-heading text-xl font-semibold">Artikel</h3>
                <div class="mt-4 space-y-4">
                    <RouterLink v-for="item in results.posts" :key="item.id" :to="`/berita/${item.slug}`" class="block rounded-2xl bg-slate-50/80 p-4 dark:bg-slate-900/60">
                        <p class="font-semibold">{{ item.title }}</p>
                        <p class="mt-2 text-sm text-slate-500 dark:text-slate-300">{{ item.excerpt }}</p>
                    </RouterLink>
                </div>
            </section>

            <section class="surface-card p-6">
                <h3 class="font-heading text-xl font-semibold">Halaman</h3>
                <div class="mt-4 space-y-4">
                    <RouterLink v-for="item in results.pages" :key="item.id" :to="`/halaman/${item.slug}`" class="block rounded-2xl bg-slate-50/80 p-4 dark:bg-slate-900/60">
                        <p class="font-semibold">{{ item.title }}</p>
                        <p class="mt-2 text-sm text-slate-500 dark:text-slate-300">{{ item.summary }}</p>
                    </RouterLink>
                </div>
            </section>

            <section class="surface-card p-6">
                <h3 class="font-heading text-xl font-semibold">Dokumen</h3>
                <div class="mt-4 space-y-4">
                    <RouterLink v-for="item in results.documents" :key="item.id" :to="`/dokumen/${item.slug}`" class="block rounded-2xl bg-slate-50/80 p-4 dark:bg-slate-900/60">
                        <p class="font-semibold">{{ item.title }}</p>
                        <p class="mt-2 text-sm text-slate-500 dark:text-slate-300">{{ item.summary }}</p>
                    </RouterLink>
                </div>
            </section>
        </div>
    </div>
</template>

<script setup>
import { ref, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import BreadcrumbTrail from '@/components/shared/BreadcrumbTrail.vue';
import SectionHeader from '@/components/shared/SectionHeader.vue';
import { useSeo } from '@/composables/useSeo';
import { api } from '@/utils/api';

const route = useRoute();
const router = useRouter();
const query = ref('');
const results = ref({
    posts: [],
    pages: [],
    documents: [],
});

useSeo(() => ({
    title: 'Pencarian | PPID BPMP NTB',
    description: 'Pencarian informasi publik, halaman, dan dokumen resmi PPID BPMP NTB.',
}));

const syncQueryFromRoute = () => {
    query.value = typeof route.query.q === 'string' ? route.query.q : '';
};

const runSearch = async () => {
    if (!query.value.trim()) {
        results.value = { posts: [], pages: [], documents: [] };
        return;
    }

    const { data } = await api.get('/public/search', {
        params: { q: query.value.trim() },
    });

    results.value = data;
};

const search = async () => {
    const normalizedQuery = query.value.trim();
    await router.push({
        name: 'search',
        query: normalizedQuery ? { q: normalizedQuery } : {},
    });
};

watch(
    () => route.query.q,
    async () => {
        syncQueryFromRoute();
        await runSearch();
    },
    { immediate: true },
);
</script>
