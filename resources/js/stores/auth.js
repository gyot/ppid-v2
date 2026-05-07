import { defineStore } from 'pinia';
import { api } from '@/utils/api';

export const useAuthStore = defineStore('auth', {
    state: () => ({
        user: null,
        loading: false,
        ready: false,
    }),
    getters: {
        isAuthenticated: (state) => Boolean(state.user),
        userRoles: (state) => state.user?.roles || [],
    },
    actions: {
        async fetchUser() {
            this.loading = true;

            try {
                const { data } = await api.get('/auth/me');
                this.user = data.user;
            } catch {
                this.user = null;
            } finally {
                this.loading = false;
                this.ready = true;
            }
        },
        async login(payload) {
            await window.axios.get('/sanctum/csrf-cookie');
            const { data } = await api.post('/auth/login', payload);
            this.user = data.user;
            this.ready = true;

            return data.user;
        },
        async logout() {
            await api.post('/auth/logout');
            this.user = null;
        },
    },
});
