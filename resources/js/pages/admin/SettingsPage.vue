<template>
    <div>
        <LoadingPanel v-if="loading" />

        <form v-else class="space-y-6" @submit.prevent="save">
            <section v-for="group in grouped" :key="group.name" class="surface-card p-6">
                <h2 class="font-heading text-2xl font-semibold capitalize">{{ formatGroup(group.name) }}</h2>
                <div class="mt-6 grid gap-5 lg:grid-cols-2">
                    <div v-for="item in group.items" :key="item.key" class="space-y-2">
                        <label class="text-sm font-semibold">{{ item.label }}</label>
                        <textarea
                            v-if="item.type === 'textarea' || item.type === 'json'"
                            v-model="item.value"
                            :rows="item.type === 'json' ? 8 : 4"
                            class="w-full rounded-2xl border-slate-200 bg-slate-50 text-sm dark:border-slate-700 dark:bg-slate-950"
                        ></textarea>
                        <input
                            v-else
                            v-model="item.value"
                            type="text"
                            class="w-full rounded-2xl border-slate-200 bg-slate-50 text-sm dark:border-slate-700 dark:bg-slate-950"
                        >
                    </div>
                </div>
            </section>

            <div class="flex justify-end">
                <button class="rounded-2xl bg-brand-blue px-5 py-3 text-sm font-semibold text-white" :disabled="saving">
                    {{ saving ? 'Menyimpan...' : 'Simpan Pengaturan' }}
                </button>
            </div>
        </form>
    </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import LoadingPanel from '@/components/shared/LoadingPanel.vue';
import { api } from '@/utils/api';

const loading = ref(true);
const saving = ref(false);
const settings = ref([]);

const grouped = computed(() => {
    const buckets = {};

    settings.value.forEach((item) => {
        buckets[item.group] ??= [];
        buckets[item.group].push(item);
    });

    return Object.entries(buckets).map(([name, items]) => ({ name, items }));
});

const formatGroup = (value) => value.replace(/-/g, ' ');

const fetchSettings = async () => {
    loading.value = true;

    try {
        const { data } = await api.get('/admin/settings');
        settings.value = (data.data || []).map((item) => ({
            ...item,
            value: item.type === 'json' ? JSON.stringify(item.value ?? [], null, 2) : item.value ?? '',
        }));
    } finally {
        loading.value = false;
    }
};

const save = async () => {
    saving.value = true;

    try {
        await api.put('/admin/settings', {
            settings: settings.value.map((item) => ({
                ...item,
                value: item.type === 'json' ? JSON.parse(item.value || '[]') : item.value,
            })),
        });
        await fetchSettings();
    } catch (error) {
        window.alert(error?.message || 'Terjadi kesalahan saat menyimpan pengaturan.');
    } finally {
        saving.value = false;
    }
};

onMounted(fetchSettings);
</script>
