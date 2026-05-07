<template>
    <div class="shell-container flex min-h-screen items-center justify-center py-10">
        <div class="grid w-full max-w-6xl gap-8 lg:grid-cols-[1.1fr_.9fr]">
            <div class="hero-panel hidden lg:block">
                <div class="relative z-10">
                    <p class="text-sm font-semibold uppercase tracking-[0.24em] text-sky-100">Admin Portal</p>
                    <h1 class="mt-5 text-5xl font-semibold text-white">Kelola portal PPID dengan alur kerja modern.</h1>
                    <p class="mt-5 max-w-xl text-lg leading-8 text-sky-100">
                        Masuk ke dashboard untuk mengelola berita, dokumen, halaman profil, media library, dan pengaturan SEO.
                    </p>
                </div>
            </div>

            <div class="surface-card p-8 sm:p-10">
                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-brand-blue">Login Admin</p>
                <h2 class="mt-3 font-heading text-3xl font-semibold">Masuk ke Dashboard</h2>
                <p class="mt-3 text-sm leading-7 text-slate-500 dark:text-slate-300">
                    Gunakan akun admin yang telah disediakan dari seeder awal.
                </p>

                <form class="mt-8 space-y-5" @submit.prevent="submit">
                    <div class="space-y-2">
                        <label class="text-sm font-semibold">Email</label>
                        <input v-model="form.email" type="email" class="w-full rounded-2xl border-slate-200 bg-slate-50 dark:border-slate-700 dark:bg-slate-900">
                        <p v-if="errors.email" class="text-xs font-medium text-rose-600">{{ errors.email[0] }}</p>
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-semibold">Password</label>
                        <input v-model="form.password" type="password" class="w-full rounded-2xl border-slate-200 bg-slate-50 dark:border-slate-700 dark:bg-slate-900">
                        <p v-if="errors.password" class="text-xs font-medium text-rose-600">{{ errors.password[0] }}</p>
                    </div>
                    <label class="flex items-center gap-3 text-sm">
                        <input v-model="form.remember" type="checkbox" class="rounded border-slate-300 text-brand-blue">
                        Ingat saya
                    </label>
                    <button type="submit" class="w-full rounded-2xl bg-brand-blue px-5 py-3 text-sm font-semibold text-white" :disabled="loading">
                        {{ loading ? 'Memproses...' : 'Masuk' }}
                    </button>
                </form>

                <div class="mt-8 rounded-3xl border border-brand-blue/10 bg-brand-blue/5 p-4 text-sm text-slate-600 dark:border-brand-blue/20 dark:bg-brand-blue/10 dark:text-slate-200">
                    <p class="font-semibold text-brand-ink dark:text-white">Akun dummy seeder</p>
                    <p class="mt-2">admin@ppid-bpmpntb.test / password</p>
                    <p>editor@ppid-bpmpntb.test / password</p>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { reactive, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useSeo } from '@/composables/useSeo';
import { useAuthStore } from '@/stores/auth';

const route = useRoute();
const router = useRouter();
const auth = useAuthStore();
const loading = ref(false);
const errors = ref({});
const form = reactive({
    email: 'admin@ppid-bpmpntb.test',
    password: 'password',
    remember: true,
});

useSeo({
    title: 'Login Admin | PPID BPMP NTB',
    description: 'Masuk ke dashboard administrasi PPID BPMP NTB.',
    robots: 'noindex,nofollow',
});

const submit = async () => {
    loading.value = true;
    errors.value = {};

    try {
        await auth.login(form);
        const redirect = typeof route.query.redirect === 'string' ? route.query.redirect : null;
        await router.push(redirect || { name: 'admin-dashboard' });
    } catch (error) {
        errors.value = error.response?.data?.errors || {};
    } finally {
        loading.value = false;
    }
};
</script>
