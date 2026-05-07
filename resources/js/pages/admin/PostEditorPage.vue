<template>
    <div class="space-y-6">
        <LoadingPanel v-if="loading" />

        <div v-else class="surface-card p-6">
            <div class="grid gap-5 xl:grid-cols-[minmax(0,1fr)_22rem]">
                <div class="space-y-5">
                    <div class="grid gap-5 md:grid-cols-2">
                        <div class="space-y-2 md:col-span-2">
                            <label class="text-sm font-semibold">Judul Artikel</label>
                            <input v-model="form.title" type="text" class="w-full rounded-2xl border-slate-200 bg-slate-50 dark:border-slate-700 dark:bg-slate-900" @input="syncSlug">
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-semibold">Slug</label>
                            <input v-model="form.slug" type="text" class="w-full rounded-2xl border-slate-200 bg-slate-50 dark:border-slate-700 dark:bg-slate-900" @input="manualSlug = true">
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-semibold">Kategori</label>
                            <select v-model="form.category_id" class="w-full rounded-2xl border-slate-200 bg-slate-50 dark:border-slate-700 dark:bg-slate-900">
                                <option :value="null">Pilih kategori</option>
                                <option v-for="category in categories" :key="category.id" :value="category.id">{{ category.name }}</option>
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-semibold">Status</label>
                            <select v-model="form.status" class="w-full rounded-2xl border-slate-200 bg-slate-50 dark:border-slate-700 dark:bg-slate-900">
                                <option value="draft">Draft</option>
                                <option value="published">Published</option>
                                <option value="scheduled">Scheduled</option>
                                <option value="archived">Archived</option>
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-semibold">Featured Image</label>
                            <select v-model="form.featured_image_id" class="w-full rounded-2xl border-slate-200 bg-slate-50 dark:border-slate-700 dark:bg-slate-900">
                                <option :value="null">Pilih media</option>
                                <option v-for="item in mediaOptions" :key="item.id" :value="item.id">{{ item.name }}</option>
                            </select>
                        </div>
                        <div class="space-y-2 md:col-span-2">
                            <label class="text-sm font-semibold">Excerpt</label>
                            <textarea v-model="form.excerpt" rows="3" class="w-full rounded-2xl border-slate-200 bg-slate-50 dark:border-slate-700 dark:bg-slate-900"></textarea>
                        </div>
                    </div>

                    <TiptapEditor
                        v-model="form.content_html"
                        :json-value="form.content_json"
                        :preview-title="form.title"
                        :preview-description="form.excerpt"
                        @update:json-value="form.content_json = $event"
                    />
                </div>

                <aside class="space-y-5">
                    <div class="surface-card p-5">
                        <div class="flex items-center justify-between">
                            <h2 class="font-heading text-lg font-semibold">Publikasi</h2>
                            <span class="text-xs font-semibold text-slate-500 dark:text-slate-300">{{ lastSavedText }}</span>
                        </div>
                        <div class="mt-5 grid gap-4">
                            <div class="space-y-2">
                                <label class="text-sm font-semibold">Tanggal Publish</label>
                                <input v-model="form.published_at" type="datetime-local" class="w-full rounded-2xl border-slate-200 bg-slate-50 text-sm dark:border-slate-700 dark:bg-slate-900">
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-semibold">Scheduled For</label>
                                <input v-model="form.scheduled_for" type="datetime-local" class="w-full rounded-2xl border-slate-200 bg-slate-50 text-sm dark:border-slate-700 dark:bg-slate-900">
                            </div>
                            <label class="flex items-center justify-between rounded-2xl border border-slate-200 px-4 py-3 dark:border-slate-700">
                                <span class="text-sm text-slate-600 dark:text-slate-200">Tandai sebagai featured</span>
                                <input v-model="form.is_featured" type="checkbox" class="rounded border-slate-300 text-brand-blue">
                            </label>
                            <div class="space-y-2">
                                <label class="text-sm font-semibold">Tags</label>
                                <input v-model="form.tagsInput" type="text" placeholder="ppid, layanan, informasi" class="w-full rounded-2xl border-slate-200 bg-slate-50 text-sm dark:border-slate-700 dark:bg-slate-900">
                            </div>
                        </div>
                    </div>

                    <div class="surface-card p-5">
                        <h2 class="font-heading text-lg font-semibold">SEO</h2>
                        <div class="mt-5 space-y-4">
                            <div class="space-y-2">
                                <label class="text-sm font-semibold">Meta Title</label>
                                <input v-model="form.meta_title" type="text" class="w-full rounded-2xl border-slate-200 bg-slate-50 text-sm dark:border-slate-700 dark:bg-slate-900">
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-semibold">Meta Description</label>
                                <textarea v-model="form.meta_description" rows="4" class="w-full rounded-2xl border-slate-200 bg-slate-50 text-sm dark:border-slate-700 dark:bg-slate-900"></textarea>
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-semibold">Canonical URL</label>
                                <input v-model="form.canonical_url" type="url" class="w-full rounded-2xl border-slate-200 bg-slate-50 text-sm dark:border-slate-700 dark:bg-slate-900">
                            </div>
                            <div class="rounded-3xl border border-brand-blue/10 bg-brand-blue/5 p-4">
                                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-brand-blue">SEO Preview</p>
                                <p class="mt-3 font-semibold text-brand-ink dark:text-white">{{ form.meta_title || form.title || 'Judul artikel' }}</p>
                                <p class="mt-2 text-xs text-emerald-700">{{ form.canonical_url || `/${form.slug || 'slug-artikel'}` }}</p>
                                <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">{{ form.meta_description || form.excerpt || 'Deskripsi meta akan tampil di sini.' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <button class="rounded-2xl bg-brand-blue px-5 py-3 text-sm font-semibold text-white" :disabled="saving" @click="save('manual')">
                            {{ saving ? 'Menyimpan...' : 'Simpan Perubahan' }}
                        </button>
                        <button class="rounded-2xl border border-slate-200 px-5 py-3 text-sm font-semibold dark:border-slate-700" :disabled="saving" @click="save('draft')">
                            Simpan Draft
                        </button>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, onMounted, reactive, ref, watch } from 'vue';
import { useRouter } from 'vue-router';
import LoadingPanel from '@/components/shared/LoadingPanel.vue';
import TiptapEditor from '@/components/editor/TiptapEditor.vue';
import { slugify } from '@/utils/slugify';
import { api } from '@/utils/api';

const props = defineProps({
    id: { type: [String, Number], default: null },
});

const router = useRouter();
const loading = ref(true);
const saving = ref(false);
const manualSlug = ref(false);
const categories = ref([]);
const mediaOptions = ref([]);
const lastSavedAt = ref(null);

const form = reactive({
    id: null,
    title: '',
    slug: '',
    excerpt: '',
    content_html: '',
    content_json: {},
    category_id: null,
    featured_image_id: null,
    status: 'draft',
    published_at: '',
    scheduled_for: '',
    meta_title: '',
    meta_description: '',
    canonical_url: '',
    tagsInput: '',
    is_featured: false,
});

const resetForm = () => {
    form.id = null;
    form.title = '';
    form.slug = '';
    form.excerpt = '';
    form.content_html = '';
    form.content_json = {};
    form.category_id = null;
    form.featured_image_id = null;
    form.status = 'draft';
    form.published_at = '';
    form.scheduled_for = '';
    form.meta_title = '';
    form.meta_description = '';
    form.canonical_url = '';
    form.tagsInput = '';
    form.is_featured = false;
    manualSlug.value = false;
    lastSavedAt.value = null;
};

const lastSavedText = computed(() => {
    if (!lastSavedAt.value) {
        return 'Belum tersimpan';
    }

    return `Tersimpan ${new Date(lastSavedAt.value).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })}`;
});

const fetchLookups = async () => {
    const [{ data: categoryData }, { data: mediaData }] = await Promise.all([
        api.get('/public/categories'),
        api.get('/admin/media', { params: { per_page: 100 } }),
    ]);

    categories.value = categoryData.data || [];
    mediaOptions.value = mediaData.data || [];
};

const assignPost = (data) => {
    form.id = data.id;
    form.title = data.title || '';
    form.slug = data.slug || '';
    form.excerpt = data.excerpt || '';
    form.content_html = data.content_html || '';
    form.content_json = data.content_json || {};
    form.category_id = data.category_id || data.category?.id || null;
    form.featured_image_id = data.featured_image_id || data.featured_image?.id || null;
    form.status = data.status || 'draft';
    form.published_at = data.published_at ? data.published_at.slice(0, 16) : '';
    form.scheduled_for = data.scheduled_for ? data.scheduled_for.slice(0, 16) : '';
    form.meta_title = data.meta_title || '';
    form.meta_description = data.meta_description || '';
    form.canonical_url = data.canonical_url || '';
    form.tagsInput = (data.tags || []).join(', ');
    form.is_featured = Boolean(data.is_featured);
    manualSlug.value = Boolean(data.slug);
};

const loadPost = async (postId) => {
    loading.value = true;
    resetForm();

    if (!postId) {
        loading.value = false;
        return;
    }

    const { data } = await api.get(`/admin/posts/${postId}`);
    assignPost(data.data);
    lastSavedAt.value = data.data.updated_at;
    loading.value = false;
};

const syncSlug = () => {
    if (!manualSlug.value) {
        form.slug = slugify(form.title);
    }
};

const payload = (mode = 'manual') => ({
    title: form.title || 'Draft Baru',
    slug: form.slug || slugify(form.title || 'draft-baru'),
    excerpt: form.excerpt,
    content_html: form.content_html,
    content_json: form.content_json,
    category_id: form.category_id,
    featured_image_id: form.featured_image_id,
    status: mode === 'draft' ? 'draft' : form.status,
    published_at: form.published_at || null,
    scheduled_for: form.scheduled_for || null,
    meta_title: form.meta_title,
    meta_description: form.meta_description,
    canonical_url: form.canonical_url || null,
    tags: form.tagsInput.split(',').map((item) => item.trim()).filter(Boolean),
    is_featured: form.is_featured,
    schema_json: [],
});

const save = async (mode = 'manual') => {
    saving.value = true;

    try {
        if (form.id) {
            const { data } = await api.put(`/admin/posts/${form.id}`, payload(mode));
            assignPost(data.data);
            lastSavedAt.value = data.data.updated_at || new Date().toISOString();
        } else {
            const { data } = await api.post('/admin/posts', payload(mode === 'manual' ? mode : 'draft'));
            assignPost(data.data);
            lastSavedAt.value = data.data.updated_at || new Date().toISOString();
            await router.replace(`/admin/posts/${data.data.id}/edit`);
        }
    } finally {
        saving.value = false;
    }
};

watch(
    () => props.id,
    async (postId) => {
        await loadPost(postId);
    },
    { immediate: true },
);

onMounted(fetchLookups);
</script>
