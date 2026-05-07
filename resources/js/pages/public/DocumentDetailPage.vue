<template>
    <div class="shell-container section-frame">
        <LoadingPanel v-if="loading" />

        <template v-else-if="document">
            <BreadcrumbTrail :items="[{ label: 'Beranda', to: '/' }, { label: 'Dokumen', to: '/dokumen' }, { label: document.title }]" />
            <RouterLink to="/dokumen" class="text-sm font-semibold text-brand-blue">Kembali ke dokumen</RouterLink>
            <div class="mt-5 max-w-4xl">
                <div class="flex flex-wrap items-center gap-3 text-xs font-semibold uppercase tracking-[0.18em] text-brand-blue">
                    <span>{{ document.category?.name || 'Dokumen' }}</span>
                    <span class="h-1 w-1 rounded-full bg-brand-yellow"></span>
                    <span>{{ formatDate(document.published_at) }}</span>
                </div>
                <h1 class="mt-4 text-4xl font-semibold leading-tight sm:text-5xl">{{ document.title }}</h1>
                <p class="mt-5 text-lg leading-8 text-slate-600 dark:text-slate-300">{{ document.summary }}</p>
            </div>

            <div class="mt-10 grid gap-8 lg:grid-cols-[minmax(0,1fr)_20rem]">
                <div class="surface-card p-8">
                    <div class="flex flex-wrap gap-4">
                        <a :href="document.download_url" class="rounded-2xl bg-brand-blue px-5 py-3 text-sm font-semibold text-white">Download Dokumen</a>
                        <a v-if="previewUrl" :href="previewUrl" target="_blank" rel="noreferrer" class="rounded-2xl border border-brand-blue/20 bg-white px-5 py-3 text-sm font-semibold text-brand-blue dark:bg-slate-900">
                            Buka File
                        </a>
                    </div>

                    <div v-if="isPdf" class="mt-6 overflow-hidden rounded-[1.75rem] border border-slate-200 dark:border-slate-800">
                        <iframe :src="previewUrl" class="h-[32rem] w-full" title="Preview PDF"></iframe>
                    </div>
                    <p v-else class="mt-6 text-sm leading-7 text-slate-500 dark:text-slate-300">
                        Preview inline tersedia untuk file PDF. Gunakan tombol download untuk membuka file lain.
                    </p>
                </div>

                <aside class="surface-card p-5">
                    <h3 class="font-heading text-lg font-semibold">Informasi Dokumen</h3>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div>
                            <dt class="text-slate-500 dark:text-slate-300">Jenis file</dt>
                            <dd class="font-semibold text-brand-ink dark:text-white">{{ document.file?.mime_type || '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-500 dark:text-slate-300">Jumlah unduhan</dt>
                            <dd class="font-semibold text-brand-ink dark:text-white">{{ document.downloads_count || 0 }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-500 dark:text-slate-300">Dilihat</dt>
                            <dd class="font-semibold text-brand-ink dark:text-white">{{ document.views_count || 0 }}</dd>
                        </div>
                    </dl>
                </aside>
            </div>
        </template>
    </div>
</template>

<script setup>
import { computed, ref, watch } from 'vue';
import { useRouter } from 'vue-router';
import BreadcrumbTrail from '@/components/shared/BreadcrumbTrail.vue';
import LoadingPanel from '@/components/shared/LoadingPanel.vue';
import { useSeo } from '@/composables/useSeo';
import { api } from '@/utils/api';

const props = defineProps({
    slug: { type: String, required: true },
});

const router = useRouter();
const loading = ref(true);
const document = ref(null);

const previewUrl = computed(() => document.value?.file?.url || null);
const isPdf = computed(() => document.value?.file?.mime_type === 'application/pdf');

useSeo(() => ({
    title: document.value?.meta_title || document.value?.title || 'Dokumen',
    description: document.value?.meta_description || document.value?.summary,
    canonicalUrl: document.value?.canonical_url || window.location.href,
    schema: document.value?.seo?.schema_json || document.value?.schema_json,
}));

const formatDate = (value) =>
    value ? new Date(value).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) : '-';

const loadDocument = async (slug) => {
    loading.value = true;
    document.value = null;

    try {
        const { data } = await api.get(`/public/documents/${slug}`);
        document.value = data.data;
    } catch (error) {
        if (error.response?.status === 404) {
            await router.replace({ name: 'not-found' });
            return;
        }
    } finally {
        loading.value = false;
    }
};

watch(
    () => props.slug,
    async (slug) => {
        await loadDocument(slug);
    },
    { immediate: true },
);
</script>
