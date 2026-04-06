import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import api from '@/utils/api'

export const useAuthStore = defineStore('auth', () => {
    // STATE (Wajib)
    const token = ref(localStorage.getItem('token') || null)
    const user = ref(JSON.parse(localStorage.getItem('user') || 'null'))

    // GETTERS (Wajib untuk kemudahan)
    const isLoggedIn = computed(() => !!token.value)
    const role = computed(() => user.value?.role || null)

    // ACTIONS (Fungsi Inti)
    function setAuth(t, u) {
        token.value = t; user.value = u
        localStorage.setItem('token', t)
        localStorage.setItem('user', JSON.stringify(u))
    }

    function clearAuth() {
        token.value = null; user.value = null
        localStorage.removeItem('token'); localStorage.removeItem('user')
    }

    async function login(email, password) {
        const { data } = await api.post('/login', { email, password })
        setAuth(data.data.token, data.data.user)
    }

    return { token, user, isLoggedIn, role, setAuth, clearAuth, login }
})