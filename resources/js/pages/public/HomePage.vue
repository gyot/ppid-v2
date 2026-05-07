<template>
    <div class="shell-container section-frame space-y-16">
        <section ref="heroRef" class="hero-panel">
            <div class="relative z-10 grid gap-10 lg:grid-cols-[1.15fr_.85fr] lg:items-center">
                <div>
                    <span class="inline-flex rounded-full border border-white/20 bg-white/10 px-4 py-1 text-xs font-semibold uppercase tracking-[0.24em] text-sky-100">
                        Portal Informasi Publik
                    </span>
                    <h1 class="mt-6 max-w-3xl text-4xl font-semibold leading-tight text-white sm:text-5xl lg:text-6xl">
                        Portal Resmi PPID BPMP NTB
                    </h1>
                    <p class="mt-5 max-w-2xl text-base leading-8 text-sky-100 sm:text-lg">
                        {{ portal.tagline }}
                    </p>
                    <div class="mt-8 flex flex-wrap gap-4">
                        <AppButton to="/berita">Lihat Informasi Publik</AppButton>
                        <AppButton href="#footer" variant="ghost">Hubungi Kami</AppButton>
                    </div>
                </div>

                <div class="relative rounded-[2rem] border border-white/15 bg-white/10 p-6 backdrop-blur">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="rounded-3xl bg-white/10 p-5">
                            <p class="text-sm text-sky-100">Akses cepat</p>
                            <p class="mt-3 text-2xl font-semibold text-white">Layanan PPID</p>
                        </div>
                        <div class="rounded-3xl bg-white/10 p-5">
                            <p class="text-sm text-sky-100">Integrasi</p>
                            <p class="mt-3 text-2xl font-semibold text-white">Dokumen & Regulasi</p>
                        </div>
                        <div class="rounded-3xl bg-white/10 p-5 sm:col-span-2">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-sky-100">Keterbukaan informasi</p>
                                    <p class="mt-3 text-3xl font-semibold text-white">Responsif, Modern, Akuntabel</p>
                                </div>
                                <ShieldCheck class="h-14 w-14 text-brand-yellow" />
                            </div>
                        </div>
                    </div>
                    <div class="pointer-events-none absolute -right-6 -top-6 h-24 w-24 rounded-[1.75rem] border border-white/20 bg-brand-yellow/20 blur-xl"></div>
                </div>
            </div>
        </section>

        <section>
            <SectionHeader
                kicker="Statistik Publik"
                title="Akses informasi yang terukur dan terus tumbuh"
                description="Portal ini dirancang untuk memudahkan masyarakat menemukan informasi, dokumen, dan laporan secara cepat dengan tampilan yang ramah di semua perangkat."
            />
            <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
                <StatCard label="Jumlah informasi publik" :value="home?.stats?.informasi_publik || 0" :icon="BookOpenText" />
                <StatCard label="Jumlah dokumen" :value="home?.stats?.dokumen || 0" :icon="FileArchive" />
                <StatCard label="Jumlah pengunjung" :value="home?.stats?.pengunjung || 0" :icon="Eye" />
                <StatCard label="Jumlah laporan" :value="home?.stats?.laporan || 0" :icon="BarChart3" />
            </div>
        </section>

        <section>
            <div class="flex items-end justify-between gap-4">
                <SectionHeader
                    kicker="Informasi Terbaru"
                    title="Publikasi dan artikel terkini"
                    description="Ikuti berita dan informasi resmi terkait program, layanan, dan pembaruan PPID BPMP NTB."
                />
                <RouterLink to="/berita" class="mb-8 hidden text-sm font-semibold text-brand-blue md:inline-flex">
                    Lihat semua
                </RouterLink>
            </div>
            <div class="grid gap-6 lg:grid-cols-3">
                <PostCard v-for="post in home?.latest_posts || []" :key="post.id" :post="post" />
            </div>
        </section>

        <section class="grid gap-8 lg:grid-cols-[.95fr_1.05fr] lg:items-start">
            <div>
                <SectionHeader
                    kicker="Profil Singkat"
                    title="Melayani keterbukaan informasi dengan pendekatan profesional"
                    description="BPMP NTB melalui PPID mendorong budaya layanan publik yang transparan, tertib dokumen, dan adaptif terhadap kebutuhan masyarakat."
                />
                <div class="surface-card p-8">
                    <p class="text-sm leading-8 text-slate-600 dark:text-slate-300">
                        Portal ini menjadi pusat informasi publik untuk profil kelembagaan, standar pelayanan, regulasi, laporan, dan arsip dokumen. Struktur informasinya disusun agar mudah dijelajahi masyarakat, media, dan pemangku kepentingan.
                    </p>
                </div>
            </div>
            <div>
                <SectionHeader
                    kicker="Layanan PPID"
                    title="Akses layanan inti dalam satu portal"
                    description="Setiap layanan dibangun dengan alur yang jelas agar masyarakat dapat menemukan langkah berikutnya tanpa kebingungan."
                />
                <div class="grid gap-5 md:grid-cols-2">
                    <ServiceCard v-for="service in home?.services || []" :key="service.title" :service="service" />
                </div>
            </div>
        </section>
    </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import { BarChart3, BookOpenText, Eye, FileArchive, ShieldCheck } from 'lucide-vue-next';
import gsap from 'gsap';
import AppButton from '@/components/shared/AppButton.vue';
import SectionHeader from '@/components/shared/SectionHeader.vue';
import PostCard from '@/components/public/PostCard.vue';
import ServiceCard from '@/components/public/ServiceCard.vue';
import StatCard from '@/components/public/StatCard.vue';
import { usePortalStore } from '@/stores/portal';
import { useSeo } from '@/composables/useSeo';

const portal = usePortalStore();
const home = ref(portal.home);
const heroRef = ref(null);

useSeo(() => ({
    title: portal.siteName,
    description: portal.tagline,
    canonicalUrl: window.location.href,
}));

onMounted(async () => {
    if (!portal.home) {
        home.value = await portal.fetchHome();
    } else {
        home.value = portal.home;
    }

    if (heroRef.value) {
        gsap.from(heroRef.value.querySelectorAll('h1, p, a, .rounded-3xl'), {
            opacity: 0,
            y: 20,
            duration: 0.8,
            stagger: 0.08,
            ease: 'power2.out',
        });
    }
});
</script>
