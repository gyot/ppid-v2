import { defineStore } from 'pinia';

const storageKey = 'ppid-theme';

export const useThemeStore = defineStore('theme', {
    state: () => ({
        mode: 'light',
    }),
    actions: {
        boot() {
            const saved = localStorage.getItem(storageKey);
            this.mode = saved || 'light';
            this.syncDom();
        },
        toggle() {
            this.mode = this.mode === 'dark' ? 'light' : 'dark';
            localStorage.setItem(storageKey, this.mode);
            this.syncDom();
        },
        syncDom() {
            document.documentElement.classList.toggle('dark', this.mode === 'dark');
        },
    },
});
