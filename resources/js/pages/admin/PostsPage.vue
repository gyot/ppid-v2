<template>
    <div class="space-y-6">
        <div class="surface-card p-5">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex flex-1 flex-wrap gap-3">
                    <input v-model="filters.search" type="search" placeholder="Cari postingan..." class="min-w-[16rem] rounded-2xl border-slate-200 bg-slate-50 text-sm dark:border-slate-700 dark:bg-slate-950">
                    <select v-model="filters.status" class="rounded-2xl border-slate-200 bg-slate-50 text-sm dark:border-slate-700 dark:bg-slate-950">
                        <option value="">Semua status</option>
                        <option value="draft">Draft</option>
                        <option value="published">Published</option>
                        <option value="scheduled">Scheduled</option>
                        <option value="archived">Archived</option>
                    </select>
                    <button class="rounded-2xl bg-brand-blue px-5 py-3 text-sm font-semibold text-white" @click="fetchPosts(1)">Terapkan</button>
                </div>
                <RouterLink to="/admin/posts/new" class="rounded-2xl bg-slate-950 px-5 py-3 text-sm font-semibold text-white">Buat Postingan</RouterLink>
            </div>
        </div>

        <LoadingPanel v-if="loading" />

        <div v-else-if="posts.length" class="space-y-4">
            <article
                v-for="post in posts"
                :key="post.id"
                class="surface-card grid gap-5 p-6 lg:grid-cols-[minmax(0,1fr)_auto]"
            >
                <div>
                    <div class="flex flex-wrap items-center gap-3 text-xs font-semibold uppercase tracking-[0.18em] text-brand-blue">
                        <span>{{ post.category?.name || 'Publikasi' }}</span>
                        <span>{{ post.status }}</span>
                        <span>{{ formatDate(post.published_at || post.created_at) }}</span>
                    </div>
                    <h3 class="mt-3 text-2xl font-semibold">{{ post.title }}</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-600 dark:text-slate-300">{{ post.excerpt }}</p>
                </div>
                <div class="flex items-start gap-3">
                    <RouterLink :to="`/admin/posts/${post.id}/edit`" class="rounded-2xl border border-slate-200 px-4 py-2 text-sm font-semibold dark:border-slate-700">Edit</RouterLink>
                    <button class="rounded-2xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white" @click="remove(post)">Trash</button>
                </div>
            </article>
        </div>
        <EmptyState v-else title="Belum ada postingan" description="Mulai dengan membuat draft atau artikel baru." />

        <PaginationNav :meta="meta" @change="fetchPosts" />
    </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import EmptyState from '@/components/shared/EmptyState.vue';
import LoadingPanel from '@/components/shared/LoadingPanel.vue';
import PaginationNav from '@/components/shared/PaginationNav.vue';
import { api } from '@/utils/api';

const loading = ref(false);
const posts = ref([]);
const meta = ref(null);
const filters = ref({
    search: '',
    status: '',
});

const formatDate = (value) =>
    value ? new Date(value).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) : '-';

const fetchPosts = async (page = 1) => {
    loading.value = true;

    try {
        const { data } = await api.get('/admin/posts', { params: { page, ...filters.value } });
        posts.value = data.data || [];
        meta.value = data;
    } finally {
        loading.value = false;
    }
};

const remove = async (post) => {
    if (!window.confirm('Pindahkan postingan ke trash?')) {
        return;
    }

    await api.delete(`/admin/posts/${post.id}`);
    await fetchPosts(meta.value?.current_page || 1);
};

onMounted(fetchPosts);
</script>
