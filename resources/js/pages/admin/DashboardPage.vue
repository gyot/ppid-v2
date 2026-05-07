<template>
    <div class="space-y-6">
        <LoadingPanel v-if="loading" />

        <template v-else>
            <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                <StatCard label="Total postingan" :value="dashboard?.stats?.posts || 0" :icon="FileText" />
                <StatCard label="Postingan publish" :value="dashboard?.stats?.published_posts || 0" :icon="BadgeCheck" />
                <StatCard label="Total dokumen" :value="dashboard?.stats?.documents || 0" :icon="FileArchive" />
                <StatCard label="Media library" :value="dashboard?.stats?.media || 0" :icon="ImageIcon" />
                <StatCard label="Jumlah user" :value="dashboard?.stats?.users || 0" :icon="Users" />
                <StatCard label="Total views" :value="dashboard?.stats?.views || 0" :icon="Eye" />
            </div>

            <div class="grid gap-6 xl:grid-cols-[1.15fr_.85fr]">
                <section class="surface-card p-6">
                    <h3 class="font-heading text-xl font-semibold">Postingan Terbaru</h3>
                    <div class="mt-5 space-y-4">
                        <article v-for="post in dashboard?.recent_posts || []" :key="post.id" class="rounded-3xl border border-slate-200 p-4 dark:border-slate-800">
                            <div class="flex flex-wrap items-center gap-3 text-xs font-semibold uppercase tracking-[0.18em] text-brand-blue">
                                <span>{{ post.category?.name || 'Publikasi' }}</span>
                                <span>{{ post.status }}</span>
                            </div>
                            <h4 class="mt-3 text-lg font-semibold">{{ post.title }}</h4>
                            <p class="mt-2 text-sm text-slate-500 dark:text-slate-300">{{ post.excerpt }}</p>
                        </article>
                    </div>
                </section>

                <section class="surface-card p-6">
                    <h3 class="font-heading text-xl font-semibold">Aktivitas Terbaru</h3>
                    <div class="mt-5 space-y-4">
                        <article v-for="activity in dashboard?.recent_activity || []" :key="activity.id" class="rounded-3xl bg-slate-50/80 p-4 dark:bg-slate-900/60">
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-brand-blue">{{ activity.event }}</p>
                            <p class="mt-2 text-sm font-semibold">{{ activity.description }}</p>
                            <p class="mt-2 text-xs text-slate-500 dark:text-slate-300">
                                {{ activity.causer?.name || 'System' }} • {{ formatDate(activity.created_at) }}
                            </p>
                        </article>
                    </div>
                </section>
            </div>
        </template>
    </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import { BadgeCheck, Eye, FileArchive, FileText, ImageIcon, Users } from 'lucide-vue-next';
import LoadingPanel from '@/components/shared/LoadingPanel.vue';
import StatCard from '@/components/public/StatCard.vue';
import { api } from '@/utils/api';

const loading = ref(true);
const dashboard = ref(null);

const formatDate = (value) =>
    value ? new Date(value).toLocaleString('id-ID', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' }) : '-';

onMounted(async () => {
    try {
        const { data } = await api.get('/admin/dashboard');
        dashboard.value = data;
    } finally {
        loading.value = false;
    }
});
</script>
