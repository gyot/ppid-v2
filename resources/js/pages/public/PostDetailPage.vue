<template>
    <div class="shell-container section-frame">
        <div v-if="loading">
            <LoadingPanel />
        </div>

        <template v-else-if="post">
            <BreadcrumbTrail :items="[{ label: 'Beranda', to: '/' }, { label: 'Berita', to: '/berita' }, { label: post.title }]" />
            <div class="max-w-4xl">
                <RouterLink to="/berita" class="text-sm font-semibold text-brand-blue">Kembali ke daftar berita</RouterLink>
                <div class="mt-5 flex flex-wrap items-center gap-3 text-xs font-semibold uppercase tracking-[0.18em] text-brand-blue">
                    <span>{{ post.category?.name || 'Publikasi' }}</span>
                    <span class="h-1 w-1 rounded-full bg-brand-yellow"></span>
                    <span>{{ formatDate(post.published_at) }}</span>
                    <span class="h-1 w-1 rounded-full bg-brand-yellow"></span>
                    <span>{{ post.reading_time }} menit baca</span>
                </div>
                <h1 class="mt-4 text-4xl font-semibold leading-tight sm:text-5xl">{{ post.title }}</h1>
                <p class="mt-5 text-lg leading-8 text-slate-600 dark:text-slate-300">{{ post.excerpt }}</p>
            </div>

            <div v-if="post.featured_image?.url" class="mt-10 overflow-hidden rounded-[2rem]">
                <img :src="post.featured_image.url" :alt="post.title" class="h-full w-full object-cover">
            </div>

            <div class="mt-12 grid gap-8 lg:grid-cols-[minmax(0,1fr)_18rem]">
                <article class="surface-card p-8">
                    <div class="prose-ppid" v-html="post.content_html"></div>
                </article>

                <aside class="space-y-5">
                    <div class="surface-card p-5">
                        <h3 class="font-heading text-lg font-semibold">Bagikan</h3>
                        <div class="mt-4 flex flex-wrap gap-3">
                            <a :href="shareLinks.whatsapp" target="_blank" rel="noreferrer" class="rounded-2xl bg-slate-950 px-4 py-2 text-sm font-semibold text-white">WhatsApp</a>
                            <a :href="shareLinks.facebook" target="_blank" rel="noreferrer" class="rounded-2xl bg-slate-950 px-4 py-2 text-sm font-semibold text-white">Facebook</a>
                            <a :href="shareLinks.twitter" target="_blank" rel="noreferrer" class="rounded-2xl bg-slate-950 px-4 py-2 text-sm font-semibold text-white">X</a>
                        </div>
                    </div>

                    <div class="surface-card p-5">
                        <h3 class="font-heading text-lg font-semibold">Artikel Terkait</h3>
                        <div class="mt-4 space-y-4">
                            <RouterLink
                                v-for="item in related"
                                :key="item.id"
                                :to="`/berita/${item.slug}`"
                                class="block rounded-2xl bg-slate-50/80 p-4 transition hover:bg-brand-blue/5 dark:bg-slate-900/60"
                            >
                                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-brand-blue">{{ item.category?.name }}</p>
                                <p class="mt-2 font-semibold text-brand-ink dark:text-white">{{ item.title }}</p>
                            </RouterLink>
                        </div>
                    </div>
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
const post = ref(null);
const related = ref([]);

useSeo(() => ({
    title: post.value?.meta_title || post.value?.title || 'Artikel',
    description: post.value?.meta_description || post.value?.excerpt,
    canonicalUrl: post.value?.canonical_url || window.location.href,
    image: post.value?.featured_image?.url || post.value?.seo?.og_image?.url,
    type: 'article',
    schema: post.value?.seo?.schema_json || post.value?.schema_json,
}));

const shareLinks = computed(() => {
    const url = encodeURIComponent(window.location.href);
    const title = encodeURIComponent(post.value?.title || '');

    return {
        whatsapp: `https://wa.me/?text=${title}%20${url}`,
        facebook: `https://www.facebook.com/sharer/sharer.php?u=${url}`,
        twitter: `https://twitter.com/intent/tweet?text=${title}&url=${url}`,
    };
});

const formatDate = (value) =>
    value ? new Date(value).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) : '-';

const loadPost = async (slug) => {
    loading.value = true;
    post.value = null;
    related.value = [];

    try {
        const { data } = await api.get(`/public/posts/${slug}`);
        post.value = data.data;
        related.value = data.related || [];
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
        await loadPost(slug);
    },
    { immediate: true },
);
</script>
