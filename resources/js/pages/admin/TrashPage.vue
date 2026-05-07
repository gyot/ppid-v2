<template>
    <div>
        <LoadingPanel v-if="loading" />

        <div v-else-if="items.length" class="surface-card overflow-hidden">
            <div class="divide-y divide-slate-100 dark:divide-slate-800">
                <article v-for="item in items" :key="`${item.type}-${item.id}`" class="flex flex-wrap items-center justify-between gap-4 p-5">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-brand-blue">{{ item.type }}</p>
                        <h3 class="mt-2 text-lg font-semibold">{{ item.title }}</h3>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-300">Dihapus: {{ formatDate(item.deleted_at) }}</p>
                    </div>
                    <div class="flex gap-3">
                        <button class="rounded-2xl border border-slate-200 px-4 py-2 text-sm font-semibold dark:border-slate-700" @click="restore(item)">Restore</button>
                        <button class="rounded-2xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white" @click="purge(item)">Hapus Permanen</button>
                    </div>
                </article>
            </div>
        </div>
        <EmptyState v-else title="Trash kosong" description="Belum ada data yang dipindahkan ke recycle bin." />
    </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import EmptyState from '@/components/shared/EmptyState.vue';
import LoadingPanel from '@/components/shared/LoadingPanel.vue';
import { api } from '@/utils/api';

const loading = ref(true);
const items = ref([]);

const formatDate = (value) =>
    value ? new Date(value).toLocaleString('id-ID', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' }) : '-';

const fetchItems = async () => {
    loading.value = true;

    try {
        const { data } = await api.get('/admin/trash');
        items.value = data.data || [];
    } finally {
        loading.value = false;
    }
};

const restore = async (item) => {
    await api.post(`/admin/trash/${item.type}/${item.id}/restore`);
    await fetchItems();
};

const purge = async (item) => {
    if (!window.confirm('Hapus permanen item ini?')) {
        return;
    }

    await api.delete(`/admin/trash/${item.type}/${item.id}/force`);
    await fetchItems();
};

onMounted(fetchItems);
</script>
