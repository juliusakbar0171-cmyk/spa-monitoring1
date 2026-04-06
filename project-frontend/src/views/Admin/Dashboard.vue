<template>
    <div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-xl font-medium">Dashboard Admin</h1>
            <span class="text-sm text-gray-500">{{ tanggal }}</span>
        </div>

        <!-- Stat Cards -->
        <div class="grid grid-cols-4 gap-3 mb-6">
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-xs text-gray-500 mb-1">Total Ticketing</p>
                <p class="text-2xl font-medium">{{ total }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-xs text-gray-500 mb-1">Pending</p>
                <p class="text-2xl font-medium text-amber-600">{{ counts.pending || 0 }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-xs text-gray-500 mb-1">Disetujui / Cair</p>
                <p class="text-2xl font-medium text-green-700">{{ (counts.approved || 0) + (counts.cair || 0) }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-xs text-gray-500 mb-1">Ditolak</p>
                <p class="text-2xl font-medium text-red-600">{{ counts.rejected || 0 }}</p>
            </div>
        </div>

        <!-- Tabel -->
        <div class="border border-gray-200 rounded-xl p-4">
            <h2 class="text-sm font-medium mb-4">Ticketing Terbaru</h2>
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-500 border-b border-gray-100">
                        <th class="pb-2 font-normal">UMKM</th>
                        <th class="pb-2 font-normal">Bantuan</th>
                        <th class="pb-2 font-normal">Nominal</th>
                        <th class="pb-2 font-normal">Tenor</th>
                        <th class="pb-2 font-normal">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-if="loading">
                        <td colspan="5" class="py-6 text-center text-gray-400">Memuat...</td>
                    </tr>
                    <tr v-else-if="!ticketings.length">
                        <td colspan="5" class="py-6 text-center text-gray-400">Belum ada data.</td>
                    </tr>
                    <tr v-for="t in ticketings" :key="t.id" class="border-b border-gray-50 last:border-0">
                        <td class="py-2">{{ t.umkm?.nama_usaha || '-' }}</td>
                        <td class="py-2">{{ t.bantuan?.nama_bantuan || '-' }}</td>
                        <td class="py-2">{{ formatRupiah(t.nominal_diajukan) }}</td>
                        <td class="py-2">{{ t.tenor_bulan }} bln</td>
                        <td class="py-2"><span :class="statusClass(t.status)" class="text-xs px-2 py-0.5 rounded">{{
                            t.status }}</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '@/utils/api'

const formatRupiah = (value) => {
    if (!value) return 'Rp 0'
    return 'Rp ' + Number(value).toLocaleString('id-ID')
}

const ticketings = ref([])
const loading = ref(true)
const counts = ref({})
const total = ref(0)
const tanggal = new Date().toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' })

const statusClass = (s) => ({
    pending: 'bg-amber-100 text-amber-800',
    survey: 'bg-blue-100 text-blue-800',
    assigned: 'bg-purple-100 text-purple-800',
    approved: 'bg-green-100 text-green-800',
    rejected: 'bg-red-100 text-red-800',
    cair: 'bg-emerald-100 text-emerald-800',
}[s] || 'bg-gray-100 text-gray-600')

onMounted(async () => {
    try {
        const res = await api.get('/ticketings')
        const data = res.data.data || []
        ticketings.value = data
        total.value = data.length
        data.forEach(t => counts.value[t.status] = (counts.value[t.status] || 0) + 1)
    } finally {
        loading.value = false
    }
})
</script>