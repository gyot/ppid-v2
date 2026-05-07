import { defineStore } from 'pinia';
import { api } from '@/utils/api';

const groupSettings = (items) =>
    items.reduce((carry, item) => {
        carry[item.group] ??= {};
        carry[item.group][item.key] = item.value;
        return carry;
    }, {});

export const usePortalStore = defineStore('portal', {
    state: () => ({
        navigation: {
            primary: [],
            footer: [],
            quick_links: [],
        },
        settings: {},
        home: null,
    }),
    getters: {
        siteName: (state) => state.settings.identity?.site_name || 'Portal Resmi PPID BPMP NTB',
        tagline: (state) => state.settings.identity?.tagline || 'Transparansi informasi publik yang cepat, akurat, dan akuntabel.',
    },
    actions: {
        async bootstrap() {
            const [{ data: navigation }, { data: settings }] = await Promise.all([
                api.get('/public/navigation'),
                api.get('/public/settings'),
            ]);

            this.navigation = navigation;
            this.settings = groupSettings(settings.data || []);
        },
        async fetchHome() {
            const { data } = await api.get('/public/home');
            this.home = data;

            if (!Object.keys(this.settings).length) {
                this.settings = groupSettings(data.settings || []);
            }

            return data;
        },
    },
});
