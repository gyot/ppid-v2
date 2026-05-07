<template>
    <div>
        <PublicNavbar :navigation="portal.navigation.primary" />
        <main class="min-h-screen">
            <RouterView />
        </main>
        <FooterSection
            :quick-links="portal.navigation.quick_links"
            :socials="portal.settings.social?.social_links || []"
            :address="portal.settings.contact?.office_address"
            :email="portal.settings.contact?.office_email"
        />
    </div>
</template>

<script setup>
import { onMounted } from 'vue';
import { RouterView } from 'vue-router';
import PublicNavbar from '@/components/public/PublicNavbar.vue';
import FooterSection from '@/components/public/FooterSection.vue';
import { usePortalStore } from '@/stores/portal';

const portal = usePortalStore();

onMounted(async () => {
    if (!portal.navigation.primary.length) {
        await portal.bootstrap();
    }
});
</script>
