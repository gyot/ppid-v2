import { slugify } from '@/utils/slugify';

const statusOptions = [
    { label: 'Draft', value: 'draft' },
    { label: 'Published', value: 'published' },
    { label: 'Scheduled', value: 'scheduled' },
    { label: 'Archived', value: 'archived' },
];

export const categoryConfig = {
    resource: 'categories',
    singular: 'Kategori',
    plural: 'kategori',
    columns: [
        { key: 'name', label: 'Nama' },
        { key: 'slug', label: 'Slug' },
        { key: 'is_active', label: 'Status', type: 'bool' },
    ],
    fields: [
        { key: 'name', label: 'Nama', type: 'text' },
        { key: 'slug', label: 'Slug', type: 'text', help: 'Kosongkan untuk generate otomatis.' },
        { key: 'description', label: 'Deskripsi', type: 'textarea' },
        { key: 'icon', label: 'Icon', type: 'text' },
        { key: 'color', label: 'Color', type: 'text' },
        { key: 'sort_order', label: 'Urutan', type: 'number', default: 0 },
        { key: 'is_active', label: 'Aktif', type: 'switch', default: true },
    ],
    toPayload: (form) => ({ ...form, slug: form.slug || slugify(form.name) }),
};

export const pageConfig = {
    resource: 'pages',
    singular: 'Halaman',
    plural: 'halaman',
    columns: [
        { key: 'title', label: 'Judul' },
        { key: 'slug', label: 'Slug' },
        { key: 'status', label: 'Status' },
    ],
    fields: [
        { key: 'title', label: 'Judul', type: 'text' },
        { key: 'slug', label: 'Slug', type: 'text' },
        { key: 'summary', label: 'Ringkasan', type: 'textarea' },
        {
            key: 'content_html',
            label: 'Konten Halaman',
            type: 'richtext',
            jsonKey: 'content_json',
            previewTitleKey: 'title',
            previewDescriptionKey: 'summary',
        },
        { key: 'template', label: 'Template', type: 'text', default: 'default' },
        { key: 'status', label: 'Status', type: 'select', options: statusOptions },
        { key: 'meta_title', label: 'Meta Title', type: 'text' },
        { key: 'meta_description', label: 'Meta Description', type: 'textarea' },
        { key: 'is_highlighted', label: 'Tampilkan sebagai highlight', type: 'switch', default: false },
    ],
    defaultFilters: { status: '' },
    filters: [
        { key: 'status', label: 'Semua status', options: statusOptions },
    ],
    toPayload: (form) => ({
        ...form,
        slug: form.slug || slugify(form.title),
        content_json: form.content_json || {},
        hero_payload: form.hero_payload || [],
        schema_json: form.schema_json || [],
    }),
};

export const documentConfig = {
    resource: 'documents',
    singular: 'Dokumen',
    plural: 'dokumen',
    columns: [
        { key: 'title', label: 'Judul' },
        { key: 'category.name', label: 'Kategori' },
        { key: 'status', label: 'Status' },
    ],
    fields: [
        { key: 'title', label: 'Judul', type: 'text' },
        { key: 'slug', label: 'Slug', type: 'text' },
        { key: 'summary', label: 'Ringkasan', type: 'textarea' },
        { key: 'category_id', label: 'Kategori', type: 'select', optionsKey: 'categories', nullable: true },
        { key: 'file_id', label: 'File Media', type: 'select', optionsKey: 'media', nullable: true, help: 'Pilih file PDF atau dokumen yang sudah diunggah ke Media Library.' },
        { key: 'status', label: 'Status', type: 'select', options: statusOptions },
        { key: 'meta_title', label: 'Meta Title', type: 'text' },
        { key: 'meta_description', label: 'Meta Description', type: 'textarea' },
    ],
    filters: [
        { key: 'status', label: 'Semua status', options: statusOptions },
    ],
    loadOptions: async (api) => {
        const [{ data: categories }, { data: media }] = await Promise.all([
            api.get('/public/categories'),
            api.get('/admin/media', { params: { per_page: 100 } }),
        ]);

        return {
            categories: (categories.data || []).map((item) => ({ label: item.name, value: item.id })),
            media: (media.data || []).map((item) => ({ label: `${item.name} (${item.extension})`, value: item.id })),
        };
    },
    toPayload: (form) => ({
        ...form,
        slug: form.slug || slugify(form.title),
        schema_json: form.schema_json || [],
    }),
};

export const menuConfig = {
    resource: 'menus',
    singular: 'Menu',
    plural: 'menu',
    columns: [
        { key: 'title', label: 'Judul' },
        { key: 'location', label: 'Lokasi' },
        { key: 'type', label: 'Tipe' },
    ],
    fields: [
        { key: 'title', label: 'Judul', type: 'text' },
        { key: 'slug', label: 'Slug', type: 'text' },
        { key: 'type', label: 'Tipe', type: 'select', options: [{ label: 'Internal', value: 'internal' }, { label: 'External', value: 'external' }] },
        { key: 'url', label: 'URL', type: 'text' },
        { key: 'target', label: 'Target', type: 'select', options: [{ label: 'Same Tab', value: '_self' }, { label: 'New Tab', value: '_blank' }] },
        { key: 'location', label: 'Lokasi', type: 'select', options: [{ label: 'Primary', value: 'primary' }, { label: 'Footer', value: 'footer' }, { label: 'Quick Links', value: 'quick-links' }] },
        { key: 'parent_id', label: 'Parent Menu', type: 'select', optionsKey: 'menus', nullable: true },
        { key: 'page_id', label: 'Halaman Terkait', type: 'select', optionsKey: 'pages', nullable: true },
        { key: 'sort_order', label: 'Urutan', type: 'number', default: 0 },
        { key: 'is_active', label: 'Aktif', type: 'switch', default: true },
    ],
    loadOptions: async (api) => {
        const [{ data: menus }, { data: pages }] = await Promise.all([
            api.get('/admin/menus', { params: { per_page: 100 } }),
            api.get('/admin/pages', { params: { per_page: 100 } }),
        ]);

        return {
            menus: (menus.data || []).map((item) => ({ label: item.title, value: item.id })),
            pages: (pages.data || []).map((item) => ({ label: item.title, value: item.id })),
        };
    },
    toPayload: (form) => ({
        ...form,
        slug: form.slug || slugify(form.title),
    }),
};

export const userConfig = {
    resource: 'users',
    singular: 'User',
    plural: 'user',
    columns: [
        { key: 'name', label: 'Nama' },
        { key: 'email', label: 'Email' },
        { key: 'roles', label: 'Role', type: 'array' },
    ],
    fields: [
        { key: 'name', label: 'Nama', type: 'text' },
        { key: 'email', label: 'Email', type: 'email' },
        { key: 'phone', label: 'Telepon', type: 'text' },
        { key: 'position', label: 'Jabatan', type: 'text' },
        { key: 'bio', label: 'Bio', type: 'textarea' },
        { key: 'password', label: 'Password', type: 'password', help: 'Kosongkan saat edit jika tidak ingin mengganti password.' },
        { key: 'roles', label: 'Role', type: 'checkboxes', options: [{ label: 'Super Admin', value: 'Super Admin' }, { label: 'Editor', value: 'Editor' }] },
        { key: 'is_active', label: 'Aktif', type: 'switch', default: true },
    ],
    toPayload: (form) => ({
        ...form,
        roles: form.roles || [],
    }),
    fromItem: (item) => ({
        ...item,
        password: '',
        roles: item.roles || [],
    }),
};
