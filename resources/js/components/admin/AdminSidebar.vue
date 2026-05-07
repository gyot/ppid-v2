<template>
    <aside class="hidden w-72 shrink-0 lg:block">
        <div class="surface-card sticky top-6 overflow-hidden p-4">
            <div class="rounded-3xl bg-gradient-to-br from-brand-blue to-brand-deep p-5 text-white">
                <p class="text-xs uppercase tracking-[0.28em] text-sky-100">CMS Dashboard</p>
                <h2 class="mt-2 font-heading text-2xl font-semibold text-white">PPID BPMP NTB</h2>
                <p class="mt-2 text-sm text-sky-100">Kelola konten, media, menu, dokumen, dan pengaturan portal.</p>
            </div>

            <nav class="mt-6 space-y-2">
                <RouterLink
                    v-for="item in items"
                    :key="item.section"
                    :to="item.to"
                    class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium transition"
                    :class="route.meta.section === item.section ? 'bg-brand-blue text-white shadow-soft' : 'text-slate-600 hover:bg-brand-blue/5 hover:text-brand-blue dark:text-slate-200 dark:hover:bg-white/5'"
                >
                    <component :is="item.icon" class="h-5 w-5" />
                    {{ item.label }}
                </RouterLink>
            </nav>
        </div>
    </aside>
</template>

<script setup>
import { useRoute } from 'vue-router';
import {
    Activity,
    FileArchive,
    FileText,
    FolderKanban,
    Home,
    Image,
    LayoutPanelTop,
    ListTree,
    Settings,
    Trash2,
    Users,
} from 'lucide-vue-next';

const route = useRoute();

const items = [
    { label: 'Dashboard', to: '/admin', section: 'dashboard', icon: Home },
    { label: 'Postingan', to: '/admin/posts', section: 'posts', icon: FileText },
    { label: 'Kategori', to: '/admin/categories', section: 'categories', icon: FolderKanban },
    { label: 'Halaman', to: '/admin/pages', section: 'pages', icon: LayoutPanelTop },
    { label: 'Dokumen', to: '/admin/documents', section: 'documents', icon: FileArchive },
    { label: 'Menu', to: '/admin/menus', section: 'menus', icon: ListTree },
    { label: 'Media Library', to: '/admin/media', section: 'media', icon: Image },
    { label: 'Users', to: '/admin/users', section: 'users', icon: Users },
    { label: 'Settings', to: '/admin/settings', section: 'settings', icon: Settings },
    { label: 'Activity Log', to: '/admin/activity', section: 'activity', icon: Activity },
    { label: 'Trash', to: '/admin/trash', section: 'trash', icon: Trash2 },
];
</script>
