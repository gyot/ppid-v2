<template>
    <div class="space-y-6">
        <div class="surface-card p-6">
            <div
                class="grid gap-4 rounded-[1.75rem] border-2 border-dashed p-5 transition"
                :class="dragActive ? 'border-brand-blue bg-brand-blue/5' : 'border-slate-200 dark:border-slate-700'"
                @dragenter.prevent="dragActive = true"
                @dragover.prevent="dragActive = true"
                @dragleave.prevent="dragActive = false"
                @drop.prevent="handleDrop"
            >
                <div class="grid gap-4 lg:grid-cols-[1fr_16rem_auto]">
                    <input v-model="folder" type="text" placeholder="Folder media, mis. berita" class="rounded-2xl border-slate-200 bg-slate-50 text-sm dark:border-slate-700 dark:bg-slate-950">
                    <input ref="fileInput" type="file" multiple class="rounded-2xl border-slate-200 bg-slate-50 text-sm file:mr-4 file:rounded-xl file:border-0 file:bg-brand-blue file:px-4 file:py-2 file:text-white dark:border-slate-700 dark:bg-slate-950">
                    <button class="rounded-2xl bg-brand-blue px-5 py-3 text-sm font-semibold text-white" :disabled="uploading" @click="upload()">
                        {{ uploading ? 'Mengunggah...' : 'Upload Media' }}
                    </button>
                </div>
                <p class="text-sm text-slate-500 dark:text-slate-300">Drag & drop file ke area ini atau pilih file manual. Mendukung multi-upload.</p>
            </div>
        </div>

        <LoadingPanel v-if="loading" />

        <div v-else-if="media.length" class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
            <article v-for="item in media" :key="item.id" class="surface-card overflow-hidden">
                <div class="aspect-square overflow-hidden bg-slate-100 dark:bg-slate-900">
                    <img v-if="item.mime_type.startsWith('image/')" :src="item.thumbnail_url || item.url" :alt="item.name" class="h-full w-full object-cover">
                    <div v-else class="flex h-full items-center justify-center">
                        <p class="text-sm font-semibold text-brand-blue">{{ item.extension?.toUpperCase() }}</p>
                    </div>
                </div>
                <div class="p-4">
                    <h3 class="truncate font-semibold">{{ item.name }}</h3>
                    <p class="mt-2 text-xs text-slate-500 dark:text-slate-300">{{ item.folder || 'uploads' }} • {{ item.extension }}</p>
                    <div class="mt-4 flex gap-2">
                        <a :href="item.url" target="_blank" rel="noreferrer" class="rounded-2xl border border-slate-200 px-3 py-2 text-xs font-semibold dark:border-slate-700">Buka</a>
                        <button class="rounded-2xl bg-rose-600 px-3 py-2 text-xs font-semibold text-white" @click="remove(item)">Trash</button>
                    </div>
                </div>
            </article>
        </div>
        <EmptyState v-else title="Media kosong" description="Unggah gambar dan dokumen untuk dipakai di konten portal." />

        <PaginationNav :meta="meta" @change="fetchMedia" />
    </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import EmptyState from '@/components/shared/EmptyState.vue';
import LoadingPanel from '@/components/shared/LoadingPanel.vue';
import PaginationNav from '@/components/shared/PaginationNav.vue';
import { api } from '@/utils/api';

const fileInput = ref(null);
const folder = ref('uploads');
const uploading = ref(false);
const loading = ref(false);
const media = ref([]);
const meta = ref(null);
const dragActive = ref(false);

const fetchMedia = async (page = 1) => {
    loading.value = true;

    try {
        const { data } = await api.get('/admin/media', { params: { page, per_page: 20 } });
        media.value = data.data || [];
        meta.value = data;
    } finally {
        loading.value = false;
    }
};

const upload = async (manualFiles = null) => {
    const files = manualFiles || fileInput.value?.files;

    if (!files?.length) {
        return;
    }

    const formData = new FormData();
    [...files].forEach((file) => formData.append('files[]', file));
    formData.append('folder', folder.value);
    formData.append('collection_name', 'library');

    uploading.value = true;

    try {
        await api.post('/admin/media/upload', formData, {
            headers: { 'Content-Type': 'multipart/form-data' },
        });

        fileInput.value.value = '';
        await fetchMedia();
    } finally {
        uploading.value = false;
    }
};

const handleDrop = async (event) => {
    dragActive.value = false;
    const files = event.dataTransfer?.files;

    if (!files?.length) {
        return;
    }

    await upload(files);
};

const remove = async (item) => {
    if (!window.confirm('Pindahkan media ke trash?')) {
        return;
    }

    await api.delete(`/admin/media/${item.id}`);
    await fetchMedia(meta.value?.current_page || 1);
};

onMounted(fetchMedia);
</script>
