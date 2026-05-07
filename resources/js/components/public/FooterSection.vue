<template>
    <footer id="footer" class="bg-brand-deep text-white">
        <div class="shell-container py-14">
            <div class="grid gap-10 lg:grid-cols-[1.6fr_1fr_1fr]">
                <div>
                    <h3 class="font-heading text-2xl font-semibold text-white">PPID BPMP NTB</h3>
                    <p class="mt-4 max-w-xl text-sm leading-7 text-sky-100">
                        Portal resmi layanan informasi publik yang dirancang untuk mendorong transparansi, akuntabilitas, dan akses informasi yang mudah bagi masyarakat.
                    </p>
                    <div class="mt-6 space-y-2 text-sm text-sky-100">
                        <p>{{ address || 'Alamat kantor belum diatur.' }}</p>
                        <p>{{ email || 'Email belum diatur.' }}</p>
                    </div>
                </div>

                <div>
                    <h4 class="font-heading text-lg font-semibold text-white">Quick Links</h4>
                    <div class="mt-4 space-y-3">
                        <RouterLink
                            v-for="item in quickLinks"
                            :key="item.id || item.slug"
                            :to="item.url"
                            class="block text-sm text-sky-100 transition hover:text-brand-yellow"
                        >
                            {{ item.title }}
                        </RouterLink>
                    </div>
                </div>

                <div>
                    <h4 class="font-heading text-lg font-semibold text-white">Sosial Media</h4>
                    <div class="mt-4 space-y-3">
                        <a
                            v-for="item in socials"
                            :key="item.name"
                            :href="item.url"
                            target="_blank"
                            rel="noreferrer"
                            class="block text-sm text-sky-100 transition hover:text-brand-yellow"
                        >
                            {{ item.name }}
                        </a>
                    </div>
                </div>
            </div>

            <div class="mt-12 border-t border-white/10 pt-6 text-sm text-sky-100">
                © {{ new Date().getFullYear() }} PPID BPMP NTB. Seluruh hak cipta dilindungi.
            </div>
        </div>
    </footer>
</template>

<script setup>
defineProps({
    quickLinks: { type: Array, default: () => [] },
    socials: { type: Array, default: () => [] },
    address: { type: String, default: '' },
    email: { type: String, default: '' },
});
</script>
