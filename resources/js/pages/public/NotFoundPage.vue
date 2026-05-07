<template>
    <div class="shell-container section-frame">
        <div class="surface-card overflow-hidden p-8 sm:p-10">
            <div class="hero-panel">
                <div class="relative z-10 max-w-3xl">
                    <p class="text-sm font-semibold uppercase tracking-[0.24em] text-sky-100">404</p>
                    <h1 class="mt-4 text-4xl font-semibold text-white sm:text-5xl">Halaman tidak ditemukan</h1>
                    <p class="mt-5 text-lg leading-8 text-sky-100">
                        Rute yang Anda buka tidak tersedia, sudah dipindahkan, atau slug yang dipakai tidak valid.
                    </p>
                    <div class="mt-8 flex flex-wrap gap-4">
                        <AppButton to="/">Kembali ke Beranda</AppButton>
                        <AppButton to="/berita" variant="ghost">Lihat Informasi Publik</AppButton>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import AppButton from '@/components/shared/AppButton.vue';
import { useSeo } from '@/composables/useSeo';

useSeo({
    title: '404 | Halaman Tidak Ditemukan',
    description: 'Halaman yang Anda cari tidak ditemukan di portal PPID BPMP NTB.',
    robots: 'noindex,nofollow',
});
</script>
