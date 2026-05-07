<template>
    <div class="shell-container section-frame">
        <LoadingPanel v-if="loading" />

        <template v-else-if="page">
            <BreadcrumbTrail :items="[{ label: 'Beranda', to: '/' }, { label: 'Halaman' }, { label: page.title }]" />
            <div class="hero-panel">
                <div class="relative z-10 max-w-4xl">
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-sky-100">Halaman Informasi</p>
                    <h1 class="mt-4 text-4xl font-semibold text-white sm:text-5xl">{{ page.title }}</h1>
                    <p class="mt-4 text-lg leading-8 text-sky-100">{{ page.summary }}</p>
                </div>
            </div>

            <article class="surface-card mt-10 p-8">
                <div class="prose-ppid" v-html="page.content_html"></div>
            </article>
        </template>
    </div>
</template>

<script setup>
import { ref, watch } from 'vue';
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
const page = ref(null);

useSeo(() => ({
    title: page.value?.meta_title || page.value?.title || 'Halaman',
    description: page.value?.meta_description || page.value?.summary,
    canonicalUrl: page.value?.canonical_url || window.location.href,
    schema: page.value?.seo?.schema_json || page.value?.schema_json,
}));

const loadPage = async (slug) => {
    loading.value = true;
    page.value = null;

    try {
        const { data } = await api.get(`/public/pages/${slug}`);
        page.value = data.data;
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
        await loadPage(slug);
    },
    { immediate: true },
);
</script>
