import { defineStore } from 'pinia';
import api from '../lib/api';

export const useAuthStore = defineStore('auth', {
    state: () => ({ user: window.MiniRed?.user?.data ?? null }),
    getters: {
        isLoggedIn: (state) => state.user !== null,
        initials: (state) => (state.user?.name ?? '?').split(' ').map((p) => p[0]).slice(0, 2).join('').toUpperCase(),
    },
    actions: {
        async logout() {
            await api.post('/logout');
            window.location.href = '/login';
        },
    },
});
