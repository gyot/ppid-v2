<template>
    <div>
        <LoadingPanel v-if="loading" />

        <div v-else-if="items.length" class="surface-card overflow-hidden">
            <div class="divide-y divide-slate-100 dark:divide-slate-800">
                <article v-for="item in items" :key="item.id" class="p-5">
                    <div class="flex flex-wrap items-center gap-3 text-xs font-semibold uppercase tracking-[0.18em] text-brand-blue">
                        <span>{{ item.event }}</span>
                        <span>{{ formatDate(item.created_at) }}</span>
                    </div>
                    <h3 class="mt-3 text-lg font-semibold">{{ item.description }}</h3>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-300">
                        {{ item.causer?.name || 'System' }} • {{ item.ip_address || 'Unknown IP' }}
                    </p>
                </article>
            </div>
        </div>

        <PaginationNav :meta="meta" @change="fetchItems" />
    </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import LoadingPanel from '@/components/shared/LoadingPanel.vue';
import PaginationNav from '@/components/shared/PaginationNav.vue';
import { api } from '@/utils/api';

const loading = ref(true);
const items = ref([]);
const meta = ref(null);

const formatDate = (value) =>
    value ? new Date(value).toLocaleString('id-ID', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' }) : '-';

const fetchItems = async (page = 1) => {
    loading.value = true;

    try {
        const { data } = await api.get('/admin/activity-logs', { params: { page } });
        items.value = data.data || [];
        meta.value = data;
    } finally {
        loading.value = false;
    }
};

onMounted(fetchItems);
</script>
