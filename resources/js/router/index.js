import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '@/stores/auth';

const routes = [
    {
        path: '/',
        component: () => import('@/layouts/PublicLayout.vue'),
        children: [
            { path: '', name: 'home', component: () => import('@/pages/public/HomePage.vue') },
            { path: 'profil', redirect: { name: 'page-detail', params: { slug: 'profil-ppid' } } },
            { path: 'berita', name: 'posts', component: () => import('@/pages/public/PostsPage.vue') },
            { path: 'berita/:slug', name: 'post-detail', component: () => import('@/pages/public/PostDetailPage.vue'), props: true },
            { path: 'dokumen', name: 'documents', component: () => import('@/pages/public/DocumentsPage.vue') },
            { path: 'dokumen/:slug', name: 'document-detail', component: () => import('@/pages/public/DocumentDetailPage.vue'), props: true },
            { path: 'halaman/:slug', name: 'page-detail', component: () => import('@/pages/public/PageDetailPage.vue'), props: true },
            { path: 'pencarian', name: 'search', component: () => import('@/pages/public/SearchPage.vue') },
        ],
    },
    {
        path: '/login',
        name: 'login',
        component: () => import('@/pages/admin/LoginPage.vue'),
        meta: { guestOnly: true },
    },
    {
        path: '/admin',
        component: () => import('@/layouts/AdminLayout.vue'),
        meta: { requiresAuth: true },
        children: [
            { path: '', name: 'admin-dashboard', component: () => import('@/pages/admin/DashboardPage.vue'), meta: { pageTitle: 'Ringkasan Dashboard', section: 'dashboard' } },
            { path: 'posts', name: 'admin-posts', component: () => import('@/pages/admin/PostsPage.vue'), meta: { pageTitle: 'Manajemen Postingan', section: 'posts' } },
            { path: 'posts/new', name: 'admin-post-create', component: () => import('@/pages/admin/PostEditorPage.vue'), props: true, meta: { pageTitle: 'Buat Postingan', section: 'posts' } },
            { path: 'posts/:id/edit', name: 'admin-post-edit', component: () => import('@/pages/admin/PostEditorPage.vue'), props: true, meta: { pageTitle: 'Edit Postingan', section: 'posts' } },
            { path: 'categories', name: 'admin-categories', component: () => import('@/pages/admin/CategoriesPage.vue'), meta: { pageTitle: 'Manajemen Kategori', section: 'categories' } },
            { path: 'pages', name: 'admin-pages', component: () => import('@/pages/admin/PagesPage.vue'), meta: { pageTitle: 'Manajemen Halaman', section: 'pages' } },
            { path: 'documents', name: 'admin-documents', component: () => import('@/pages/admin/DocumentsPage.vue'), meta: { pageTitle: 'Manajemen Dokumen', section: 'documents' } },
            { path: 'menus', name: 'admin-menus', component: () => import('@/pages/admin/MenusPage.vue'), meta: { pageTitle: 'Manajemen Menu', section: 'menus' } },
            { path: 'users', name: 'admin-users', component: () => import('@/pages/admin/UsersPage.vue'), meta: { pageTitle: 'Manajemen User', section: 'users' } },
            { path: 'media', name: 'admin-media', component: () => import('@/pages/admin/MediaPage.vue'), meta: { pageTitle: 'Media Library', section: 'media' } },
            { path: 'settings', name: 'admin-settings', component: () => import('@/pages/admin/SettingsPage.vue'), meta: { pageTitle: 'Pengaturan Portal', section: 'settings' } },
            { path: 'activity', name: 'admin-activity', component: () => import('@/pages/admin/ActivityPage.vue'), meta: { pageTitle: 'Activity Log', section: 'activity' } },
            { path: 'trash', name: 'admin-trash', component: () => import('@/pages/admin/TrashPage.vue'), meta: { pageTitle: 'Trash & Recycle Bin', section: 'trash' } },
        ],
    },
    {
        path: '/:pathMatch(.*)*',
        name: 'not-found',
        component: () => import('@/pages/public/NotFoundPage.vue'),
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
    scrollBehavior(to, from, savedPosition) {
        if (savedPosition) {
            return savedPosition;
        }

        if (to.hash) {
            return {
                el: to.hash,
                top: 24,
                behavior: 'smooth',
            };
        }

        return { top: 0, behavior: 'smooth' };
    },
});

router.beforeEach(async (to) => {
    const auth = useAuthStore();
    const needsAuthContext = Boolean(to.meta.requiresAuth || to.meta.guestOnly);

    if (needsAuthContext && !auth.ready) {
        await auth.fetchUser();
    }

    if (to.meta.requiresAuth && !auth.isAuthenticated) {
        return { name: 'login', query: { redirect: to.fullPath } };
    }

    if (to.meta.guestOnly && auth.isAuthenticated) {
        return { name: 'admin-dashboard' };
    }

    return true;
});

export default router;
