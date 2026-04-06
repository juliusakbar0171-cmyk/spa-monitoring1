<template>
    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <form @submit.prevent="handleLogin" class="bg-white text-gray-500 max-w-87.5 w-full mx-4 md:p-6 p-4 text-left text-sm rounded-xl shadow-[0px_0px_10px_0px] shadow-black/10">
            <h2 class="text-2xl font-semibold mb-6 text-center text-gray-800">Login Now</h2>
            
            <p v-if="error" class="text-red-500 text-center mb-3">{{ error }}</p>
            
            <input v-model="form.email" class="w-full border my-3 border-gray-500/30 outline-none rounded-full py-2.5 px-4" type="email" placeholder="Enter your email" required>
            <input v-model="form.password" class="w-full border mt-1 border-gray-500/30 outline-none rounded-full py-2.5 px-4" type="password" placeholder="Enter your password" required>
            
            <div class="text-right py-4">
                <a class="text-blue-600 underline" href="#">Forgot Password</a>
            </div>
            
            <button type="submit" :disabled="loading" class="w-full mb-3 bg-indigo-500 hover:bg-indigo-600/90 active:scale-95 transition py-2.5 rounded-full text-white">
                {{ loading ? 'Loading...' : 'Log in' }}
            </button>
            <p class="text-center mt-4">Don't have an account? <a href="/register" class="text-blue-500 underline">Signup Now</a></p>
        </form>
    </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import api from '@/utils/api' // sesuaikan path

const router = useRouter()

const form = ref({ email: '', password: '' })
const error = ref('')
const loading = ref(false)
const handleLogin = async () => {
    error.value = ''
    loading.value = true
    try {
        // Coba admin dulu
        const res = await api.post('/admin/login', form.value)
        const { token, user } = res.data

        localStorage.setItem('token', token)
        localStorage.setItem('user', JSON.stringify(user))

        if (user.role === 'admin') router.push('/admin/dashboard')
        else if (user.role === 'survey') router.push('/survey/ticketings')
        else router.push('/customer/ticketings')

    } catch (err) {
        error.value = err.response?.data?.message || 'Login gagal.'
    } finally {
        loading.value = false
    }
}
</script>