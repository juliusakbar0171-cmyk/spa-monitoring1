<template>
    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <form class="bg-white text-gray-500 max-w-87.5 w-full mx-4 md:p-6 p-4 text-left text-sm rounded-xl shadow-[0px_0px_10px_0px] shadow-black/10">
            <h2 class="text-2xl font-semibold mb-6 text-center text-gray-800">Register Now</h2>
            <input id="name" class="w-full border my-3 border-gray-500/30 outline-none rounded-full py-2.5 px-4" type="text" placeholder="Enter your full name" required>
            <input id="email" class="w-full border my-3 border-gray-500/30 outline-none rounded-full py-2.5 px-4" type="email" placeholder="Enter your email" required>
            <input id="password" class="w-full border mt-1 border-gray-500/30 outline-none rounded-full py-2.5 px-4" type="password" placeholder="Enter your password" required>
            <input id="password_confirmation" class="w-full border my-3 border-gray-500/30 outline-none rounded-full py-2.5 px-4" type="password" placeholder="Confirm your password" required>
            <button type="submit" class="w-full mb-3 mt-4 bg-indigo-500 hover:bg-indigo-600/90 active:scale-95 transition py-2.5 rounded-full text-white">Register</button>
            <p class="text-center mt-4">Already have an account? <a href="/login" class="text-blue-500 underline">Login Now</a></p>
        </form>
    </div>
</template>
<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import api from '@/utils/api'

const router = useRouter()

const form = ref({ name: '', email: '', password: '', password_confirmation: '' })
const error = ref('')
const loading = ref(false)

const handleRegister = async () => {
    error.value = ''
    loading.value = true
    try {
        const res = await api.post('/register', form.value)
        const { token, user } = res.data

        localStorage.setItem('token', token)
        localStorage.setItem('user', JSON.stringify(user))

        router.push('/customer/ticketings')

    } catch (err) {
        error.value = err.response?.data?.message || 'Register gagal.'
    } finally {
        loading.value = false
    }
}
</script>