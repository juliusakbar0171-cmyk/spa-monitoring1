import axios from 'axios'

const api = axios.create({
    baseURL: '/api',
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
    },
})

api.interceptors.request.use(config => {
    const token = localStorage.getItem('token')
    if (token) {
        config.headers.Authorization = `Bearer ${token}`
        // Bagian ini di dalam interceptors.request
        if (config.data instanceof FormData) {
            delete config.headers['Content-Type']
        }
    }
    return config

})

export default api