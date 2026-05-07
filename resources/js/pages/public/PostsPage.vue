<template>
    <div class="shell-container section-frame">
        <BreadcrumbTrail :items="[{ label: 'Beranda', to: '/' }, { label: 'Berita' }]" />
        <SectionHeader
            kicker="Artikel & Berita"
            title="Informasi terbaru dari PPID BPMP NTB"
            description="Jelajahi publikasi terbaru, cari berdasarkan kata kunci, dan saring berdasarkan kategori."
        />

        <div class="surface-card mb-8 grid gap-4 p-5 lg:grid-cols-[1fr_18rem_auto]">
            <input v-model="filters.search" type="search" placeholder="Cari judul atau ringkasan..." class="rounded-2xl border-slate-200 bg-slate-50 text-sm dark:border-slate-700 dark:bg-slate-950" @keyup.enter="applyFilters(1)">
            <select v-model="filters.category" class="rounded-2xl border-slate-200 bg-slate-50 text-sm dark:border-slate-700 dark:bg-slate-950">
                <option value="">Semua kategori</option>
                <option v-for="category in categories" :key="category.id" :value="category.slug">{{ category.name }}</option>
            </select>
            <button class="rounded-2xl bg-brand-blue px-5 py-3 text-sm font-semibold text-white" @click="applyFilters(1)">Terapkan</button>
        </div>

        <LoadingPanel v-if="loading" />
        <div v-else-if="posts.length" class="grid gap-6 lg:grid-cols-3">
            <PostCard v-for="post in posts" :key="post.id" :post="post" />
        </div>
        <EmptyState v-else title="Belum ada artikel" description="Coba ubah kata kunci pencarian atau pilih kategori lain." />

        <PaginationNav
            :meta="meta"
            @change="applyFilters"
        />
    </div>
</template>

<script setup>
import { onMounted, ref, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import PostCard from '@/components/public/PostCard.vue';
import BreadcrumbTrail from '@/components/shared/BreadcrumbTrail.vue';
import EmptyState from '@/components/shared/EmptyState.vue';
import LoadingPanel from '@/components/shared/LoadingPanel.vue';
import PaginationNav from '@/components/shared/PaginationNav.vue';
import SectionHeader from '@/components/shared/SectionHeader.vue';
import { useSeo } from '@/composables/useSeo';
import { api } from '@/utils/api';

const route = useRoute();
const router = useRouter();
const loading = ref(false);
const posts = ref([]);
const meta = ref(null);
const categories = ref([]);
const filters = ref({
    search: '',
    category: '',
});

useSeo(() => ({
    title: 'Artikel & Berita | PPID BPMP NTB',
    description: 'Kumpulan artikel, berita, dan informasi publik resmi PPID BPMP NTB.',
}));

const syncFiltersFromRoute = () => {
    filters.value.search = typeof route.query.search === 'string' ? route.query.search : '';
    filters.value.category = typeof route.query.category === 'string' ? route.query.category : '';
};

const fetchCategories = async () => {
    const { data } = await api.get('/public/categories');
    categories.value = data.data || [];
};

const fetchPosts = async (page = 1) => {
    loading.value = true;

    try {
        const { data } = await api.get('/public/posts', {
            params: {
                ...filters.value,
                page,
            },
        });

        posts.value = data.data || [];
        meta.value = data;
    } finally {
        loading.value = false;
    }
};

const applyFilters = async (page = 1) => {
    const query = {};
    const search = filters.value.search.trim();

    if (search) {
        query.search = search;
    }

    if (filters.value.category) {
        query.category = filters.value.category;
    }

    if (page > 1) {
        query.page = String(page);
    }

    await router.push({ name: 'posts', query });
};

watch(
    () => [route.query.search, route.query.category, route.query.page],
    async () => {
        syncFiltersFromRoute();
        const page = Number.parseInt(typeof route.query.page === 'string' ? route.query.page : '1', 10) || 1;
        await fetchPosts(page);
    },
    { immediate: true },
);

onMounted(fetchCategories);
</script>
