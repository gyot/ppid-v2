<template>
    <div class="shell-container section-frame">
        <BreadcrumbTrail :items="[{ label: 'Beranda', to: '/' }, { label: 'Dokumen Publik' }]" />
        <SectionHeader
            kicker="Dokumen Publik"
            title="Telusuri dokumen dan arsip resmi"
            description="Cari dokumen publik, laporan, dan regulasi yang tersedia dalam portal PPID BPMP NTB."
        />

        <div class="surface-card mb-8 grid gap-4 p-5 lg:grid-cols-[1fr_18rem_auto]">
            <input v-model="filters.search" type="search" placeholder="Cari dokumen..." class="rounded-2xl border-slate-200 bg-slate-50 text-sm dark:border-slate-700 dark:bg-slate-950" @keyup.enter="applyFilters(1)">
            <select v-model="filters.category" class="rounded-2xl border-slate-200 bg-slate-50 text-sm dark:border-slate-700 dark:bg-slate-950">
                <option value="">Semua kategori</option>
                <option v-for="category in categories" :key="category.id" :value="category.slug">{{ category.name }}</option>
            </select>
            <button class="rounded-2xl bg-brand-blue px-5 py-3 text-sm font-semibold text-white" @click="applyFilters(1)">Terapkan</button>
        </div>

        <LoadingPanel v-if="loading" />
        <div v-else-if="documents.length" class="grid gap-5">
            <article
                v-for="document in documents"
                :key="document.id"
                class="surface-card grid gap-5 p-6 lg:grid-cols-[minmax(0,1fr)_auto]"
            >
                <div>
                    <div class="flex flex-wrap items-center gap-3 text-xs font-semibold uppercase tracking-[0.18em] text-brand-blue">
                        <span>{{ document.category?.name || 'Dokumen' }}</span>
                        <span class="h-1 w-1 rounded-full bg-brand-yellow"></span>
                        <span>{{ formatDate(document.published_at) }}</span>
                    </div>
                    <h3 class="mt-3 text-2xl font-semibold">{{ document.title }}</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-600 dark:text-slate-300">{{ document.summary }}</p>
                </div>
                <div class="flex items-center">
                    <RouterLink :to="`/dokumen/${document.slug}`" class="rounded-2xl bg-brand-blue px-5 py-3 text-sm font-semibold text-white">
                        Lihat Detail
                    </RouterLink>
                </div>
            </article>
        </div>
        <EmptyState v-else title="Dokumen belum tersedia" description="Belum ada dokumen yang sesuai dengan pencarian Anda." />

        <PaginationNav :meta="meta" @change="applyFilters" />
    </div>
</template>

<script setup>
import { onMounted, ref, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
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
const documents = ref([]);
const meta = ref(null);
const categories = ref([]);
const filters = ref({
    search: '',
    category: '',
});

useSeo(() => ({
    title: 'Dokumen Publik | PPID BPMP NTB',
    description: 'Katalog dokumen publik, laporan, dan regulasi resmi PPID BPMP NTB.',
}));

const formatDate = (value) =>
    value ? new Date(value).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) : '-';

const syncFiltersFromRoute = () => {
    filters.value.search = typeof route.query.search === 'string' ? route.query.search : '';
    filters.value.category = typeof route.query.category === 'string' ? route.query.category : '';
};

const fetchCategories = async () => {
    const { data } = await api.get('/public/categories');
    categories.value = data.data || [];
};

const fetchDocuments = async (page = 1) => {
    loading.value = true;

    try {
        const { data } = await api.get('/public/documents', {
            params: {
                ...filters.value,
                page,
            },
        });

        documents.value = data.data || [];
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

    await router.push({ name: 'documents', query });
};

watch(
    () => [route.query.search, route.query.category, route.query.page],
    async () => {
        syncFiltersFromRoute();
        const page = Number.parseInt(typeof route.query.page === 'string' ? route.query.page : '1', 10) || 1;
        await fetchDocuments(page);
    },
    { immediate: true },
);

onMounted(fetchCategories);
</script>
