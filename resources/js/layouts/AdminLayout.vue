<template>
    <div class="shell-container py-6 lg:flex lg:gap-6">
        <AdminSidebar />
        <div class="min-w-0 flex-1">
            <div class="surface-card mb-6 flex flex-wrap items-center justify-between gap-4 px-5 py-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.28em] text-brand-blue">Admin Panel</p>
                    <h1 class="mt-1 font-heading text-2xl font-semibold">{{ pageTitle }}</h1>
                </div>
                <div class="flex items-center gap-3">
                    <ThemeToggle />
                    <div class="rounded-2xl border border-slate-200 px-4 py-2 text-sm dark:border-slate-700">
                        {{ auth.user?.name || 'Administrator' }}
                    </div>
                    <button
                        type="button"
                        class="rounded-2xl bg-slate-950 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800"
                        @click="logout"
                    >
                        Logout
                    </button>
                </div>
            </div>

            <RouterView />
        </div>
    </div>
</template>

<script setup>
import { computed, onMounted } from 'vue';
import { RouterView, useRoute, useRouter } from 'vue-router';
import AdminSidebar from '@/components/admin/AdminSidebar.vue';
import ThemeToggle from '@/components/shared/ThemeToggle.vue';
import { useAuthStore } from '@/stores/auth';
import { usePortalStore } from '@/stores/portal';

const route = useRoute();
const router = useRouter();
const auth = useAuthStore();
const portal = usePortalStore();

const pageTitle = computed(() => route.meta.pageTitle || 'Admin Dashboard');

const logout = async () => {
    await auth.logout();
    await router.push({ name: 'login' });
};

onMounted(async () => {
    if (!portal.navigation.primary.length) {
        await portal.bootstrap();
    }
});
</script>
