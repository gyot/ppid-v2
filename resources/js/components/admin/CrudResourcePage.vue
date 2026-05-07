<template>
    <div>
        <div class="surface-card mb-6 p-5">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex flex-1 flex-wrap gap-3">
                    <input
                        v-model="filters.search"
                        type="search"
                        placeholder="Cari data..."
                        class="min-w-[16rem] rounded-2xl border-slate-200 bg-slate-50 text-sm dark:border-slate-700 dark:bg-slate-950"
                    >
                    <select
                        v-for="selectFilter in config.filters || []"
                        :key="selectFilter.key"
                        v-model="filters[selectFilter.key]"
                        class="rounded-2xl border-slate-200 bg-slate-50 text-sm dark:border-slate-700 dark:bg-slate-950"
                    >
                        <option value="">{{ selectFilter.label }}</option>
                        <option v-for="option in selectFilter.options" :key="option.value" :value="option.value">{{ option.label }}</option>
                    </select>
                    <button class="rounded-2xl bg-brand-blue px-5 py-3 text-sm font-semibold text-white" @click="fetchItems(1)">Terapkan</button>
                </div>
                <button class="rounded-2xl bg-slate-950 px-5 py-3 text-sm font-semibold text-white" @click="openCreate">
                    Tambah {{ config.singular }}
                </button>
            </div>
        </div>

        <LoadingPanel v-if="loading" />

        <div v-else-if="items.length" class="surface-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                    <thead class="bg-slate-50 dark:bg-slate-900/70">
                        <tr>
                            <th v-for="column in config.columns" :key="column.key" class="px-5 py-4 text-left font-semibold text-slate-500 dark:text-slate-300">
                                {{ column.label }}
                            </th>
                            <th class="px-5 py-4 text-right font-semibold text-slate-500 dark:text-slate-300">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        <tr v-for="item in items" :key="item.id" class="align-top">
                            <td v-for="column in config.columns" :key="column.key" class="px-5 py-4 text-slate-700 dark:text-slate-100">
                                <template v-if="column.type === 'bool'">
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold" :class="item[column.key] ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700'">
                                        {{ item[column.key] ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </template>
                                <template v-else-if="column.type === 'array'">
                                    {{ (item[column.key] || []).join(', ') }}
                                </template>
                                <template v-else>
                                    {{ column.format ? column.format(item) : resolveValue(item, column.key) }}
                                </template>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-2">
                                    <button class="rounded-2xl border border-slate-200 px-4 py-2 text-xs font-semibold dark:border-slate-700" @click="openEdit(item)">Edit</button>
                                    <button class="rounded-2xl bg-rose-600 px-4 py-2 text-xs font-semibold text-white" @click="remove(item)">Trash</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <EmptyState v-else :title="`Belum ada ${config.plural}`" :description="`Tambahkan ${config.singular.toLowerCase()} pertama untuk memulai.`" />

        <PaginationNav :meta="meta" @change="fetchItems" />

        <div v-if="drawerOpen" class="fixed inset-0 z-50 flex justify-end bg-slate-950/40 backdrop-blur-sm">
            <div class="h-full w-full max-w-2xl overflow-y-auto bg-white p-6 shadow-2xl dark:bg-slate-950">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.22em] text-brand-blue">CMS Form</p>
                        <h2 class="mt-2 font-heading text-2xl font-semibold">{{ editingId ? `Edit ${config.singular}` : `Tambah ${config.singular}` }}</h2>
                    </div>
                    <button class="rounded-2xl border border-slate-200 px-4 py-2 text-sm dark:border-slate-700" @click="drawerOpen = false">Tutup</button>
                </div>

                <form class="mt-8 space-y-5" @submit.prevent="submit">
                    <div v-for="field in config.fields" :key="field.key" class="space-y-2">
                        <label class="text-sm font-semibold text-slate-700 dark:text-slate-100">{{ field.label }}</label>

                        <TiptapEditor
                            v-if="field.type === 'richtext'"
                            v-model="form[field.key]"
                            :json-value="form[resolveEditorJsonKey(field)]"
                            :preview-title="resolveEditorPreviewValue(field.previewTitleKey)"
                            :preview-description="resolveEditorPreviewValue(field.previewDescriptionKey)"
                            @update:json-value="form[resolveEditorJsonKey(field)] = $event"
                        />

                        <textarea
                            v-else-if="field.type === 'textarea'"
                            v-model="form[field.key]"
                            rows="4"
                            class="w-full rounded-2xl border-slate-200 bg-slate-50 text-sm dark:border-slate-700 dark:bg-slate-900"
                        ></textarea>

                        <select
                            v-else-if="field.type === 'select'"
                            v-model="form[field.key]"
                            class="w-full rounded-2xl border-slate-200 bg-slate-50 text-sm dark:border-slate-700 dark:bg-slate-900"
                        >
                            <option :value="field.nullable ? null : ''">{{ field.placeholder || 'Pilih opsi' }}</option>
                            <option
                                v-for="option in resolveOptions(field)"
                                :key="option.value"
                                :value="option.value"
                            >
                                {{ option.label }}
                            </option>
                        </select>

                        <div v-else-if="field.type === 'checkboxes'" class="grid gap-2 sm:grid-cols-2">
                            <label
                                v-for="option in resolveOptions(field)"
                                :key="option.value"
                                class="flex items-center gap-3 rounded-2xl border border-slate-200 px-4 py-3 dark:border-slate-700"
                            >
                                <input
                                    v-model="form[field.key]"
                                    type="checkbox"
                                    :value="option.value"
                                    class="rounded border-slate-300 text-brand-blue"
                                >
                                <span class="text-sm">{{ option.label }}</span>
                            </label>
                        </div>

                        <label
                            v-else-if="field.type === 'switch'"
                            class="flex items-center justify-between rounded-2xl border border-slate-200 px-4 py-3 dark:border-slate-700"
                        >
                            <span class="text-sm text-slate-600 dark:text-slate-200">{{ field.help || field.label }}</span>
                            <input v-model="form[field.key]" type="checkbox" class="rounded border-slate-300 text-brand-blue">
                        </label>

                        <input
                            v-else
                            v-model="form[field.key]"
                            :type="field.type || 'text'"
                            class="w-full rounded-2xl border-slate-200 bg-slate-50 text-sm dark:border-slate-700 dark:bg-slate-900"
                        >

                        <p v-if="field.help && field.type !== 'switch'" class="text-xs text-slate-500 dark:text-slate-300">{{ field.help }}</p>
                        <p v-if="errors[field.key]" class="text-xs font-medium text-rose-600">{{ errors[field.key][0] }}</p>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4">
                        <button type="button" class="rounded-2xl border border-slate-200 px-5 py-3 text-sm font-semibold dark:border-slate-700" @click="drawerOpen = false">
                            Batal
                        </button>
                        <button type="submit" class="rounded-2xl bg-brand-blue px-5 py-3 text-sm font-semibold text-white" :disabled="submitting">
                            {{ submitting ? 'Menyimpan...' : 'Simpan' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import TiptapEditor from '@/components/editor/TiptapEditor.vue';
import { api } from '@/utils/api';
import EmptyState from '@/components/shared/EmptyState.vue';
import LoadingPanel from '@/components/shared/LoadingPanel.vue';
import PaginationNav from '@/components/shared/PaginationNav.vue';

const props = defineProps({
    config: { type: Object, required: true },
});

const items = ref([]);
const loading = ref(false);
const submitting = ref(false);
const drawerOpen = ref(false);
const editingId = ref(null);
const form = ref({});
const errors = ref({});
const meta = ref(null);
const optionsMap = ref({});
const filters = ref({
    search: '',
    ...(props.config.defaultFilters || {}),
});

const resolveValue = (item, key) =>
    key.split('.').reduce((carry, chunk) => carry?.[chunk], item) ?? '-';

const resolveOptions = (field) => field.options || optionsMap.value[field.optionsKey] || [];
const resolveEditorJsonKey = (field) =>
    field.jsonKey || (field.key.endsWith('_html') ? field.key.replace(/_html$/, '_json') : `${field.key}_json`);
const resolveEditorPreviewValue = (key) => (key ? form.value[key] || '' : '');

const basePayload = computed(() => {
    const payload = {};

    props.config.fields.forEach((field) => {
        payload[field.key] = field.default ?? (field.type === 'switch' ? false : field.type === 'checkboxes' ? [] : '');

        if (field.type === 'richtext') {
            payload[resolveEditorJsonKey(field)] = field.jsonDefault ?? {};
        }
    });

    return payload;
});

const fetchItems = async (page = 1) => {
    loading.value = true;

    try {
        const { data } = await api.get(`/admin/${props.config.resource}`, {
            params: {
                page,
                ...filters.value,
            },
        });

        items.value = data.data || [];
        meta.value = data;
    } finally {
        loading.value = false;
    }
};

const loadOptions = async () => {
    if (!props.config.loadOptions) {
        return;
    }

    optionsMap.value = await props.config.loadOptions(api);
};

const openCreate = () => {
    editingId.value = null;
    errors.value = {};
    form.value = { ...basePayload.value };
    drawerOpen.value = true;
};

const openEdit = (item) => {
    editingId.value = item.id;
    errors.value = {};
    form.value = {
        ...basePayload.value,
        ...(props.config.fromItem ? props.config.fromItem(item) : item),
    };
    drawerOpen.value = true;
};

const submit = async () => {
    submitting.value = true;
    errors.value = {};

    try {
        const payload = props.config.toPayload ? props.config.toPayload({ ...form.value }) : { ...form.value };
        const endpoint = editingId.value ? `/admin/${props.config.resource}/${editingId.value}` : `/admin/${props.config.resource}`;
        const method = editingId.value ? 'put' : 'post';
        await api[method](endpoint, payload);
        drawerOpen.value = false;
        await Promise.all([fetchItems(meta.value?.current_page || 1), loadOptions()]);
    } catch (error) {
        errors.value = error.response?.data?.errors || {};
    } finally {
        submitting.value = false;
    }
};

const remove = async (item) => {
    if (!window.confirm(`Pindahkan ${props.config.singular.toLowerCase()} ke trash?`)) {
        return;
    }

    await api.delete(`/admin/${props.config.resource}/${item.id}`);
    await fetchItems(meta.value?.current_page || 1);
};

onMounted(async () => {
    await Promise.all([fetchItems(), loadOptions()]);
});
</script>
