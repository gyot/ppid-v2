import '@fontsource/inter/400.css';
import '@fontsource/inter/500.css';
import '@fontsource/inter/600.css';
import '@fontsource/inter/700.css';
import '@fontsource/montserrat/500.css';
import '@fontsource/montserrat/600.css';
import '@fontsource/montserrat/700.css';
import './bootstrap';
import '../css/app.css';

import { createApp } from 'vue';
import { createPinia } from 'pinia';

import AppShell from '@/AppShell.vue';
import router from '@/router';
import { useThemeStore } from '@/stores/theme';

const app = createApp(AppShell);
const pinia = createPinia();

app.use(pinia);
app.use(router);

useThemeStore(pinia).boot();

app.mount('#app');
