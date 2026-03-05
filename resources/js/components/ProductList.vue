<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const emit = defineEmits(['go-to-crud'])

const products = ref([])
const loading = ref(true)
const meta = ref(null)

const getProducts = async () => {
    loading.value = true
    try {
        const res = await axios.get('/api/products')
        products.value = res.data.data
        meta.value = res.data.meta ?? null
    } catch (e) {
        console.error(e)
    } finally {
        loading.value = false
    }
}

const formatPrice = (price) =>
    new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(price)

onMounted(getProducts)
</script>

<template>
    <div class="min-h-screen bg-gradient-to-br from-slate-100 to-blue-50 p-8">
        <div class="max-w-6xl mx-auto">

            <!-- Header -->
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-slate-800">Daftar Produk</h1>
                    <p class="text-slate-500 mt-1 text-sm">Lihat semua produk yang tersedia di database</p>
                </div>
                <button
                    @click="$emit('go-to-crud')"
                    class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 active:scale-95 transition-all text-white font-semibold px-5 py-2.5 rounded-xl shadow-lg shadow-blue-200">
                    Kelola Produk
                </button>
            </div>

            <!-- Table Card -->
            <div class="bg-white rounded-2xl shadow-md overflow-hidden">

                <!-- Loading -->
                <div v-if="loading" class="flex items-center justify-center py-20 text-slate-400">
                    <svg class="animate-spin h-7 w-7 mr-3 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                    </svg>
                    Memuat data...
                </div>

                <!-- Empty -->
                <div v-else-if="products.length === 0" class="flex flex-col items-center justify-center py-20 text-slate-400">
                    <span class="text-5xl mb-3">🗃️</span>
                    <p class="text-lg font-medium">Belum ada produk</p>
                    <p class="text-sm mt-1">Tambahkan produk melalui halaman CRUD</p>
                </div>

                <!-- Table -->
                <table v-else class="w-full text-sm text-left">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3 text-slate-500 font-semibold w-12">#</th>
                            <th class="px-4 py-3 text-slate-500 font-semibold w-20">Gambar</th>
                            <th class="px-4 py-3 text-slate-500 font-semibold">Nama Produk</th>
                            <th class="px-4 py-3 text-slate-500 font-semibold">Deskripsi</th>
                            <th class="px-4 py-3 text-slate-500 font-semibold">Harga</th>
                            <th class="px-4 py-3 text-slate-500 font-semibold text-center">Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="(product, index) in products"
                            :key="product.id"
                            class="border-b border-slate-100 hover:bg-blue-50 transition-colors">

                            <td class="px-4 py-3 text-slate-400 font-mono">{{ index + 1 }}</td>

                            <td class="px-4 py-3">
                                <img
                                    v-if="product.image"
                                    :src="product.image"
                                    class="w-14 h-14 object-cover rounded-lg shadow-sm border border-slate-100" />
                                <div
                                    v-else
                                    class="w-14 h-14 rounded-lg bg-slate-100 flex items-center justify-center text-slate-300 text-xl">
                                    🖼️
                                </div>
                            </td>

                            <td class="px-4 py-3 font-semibold text-slate-800">{{ product.name }}</td>
                            <td class="px-4 py-3 text-slate-500 max-w-xs truncate">{{ product.description ?? '-' }}</td>
                            <td class="px-4 py-3 text-green-700 font-semibold">{{ formatPrice(product.price) }}</td>

                            <td class="px-4 py-3 text-center">
                                <span
                                    :class="product.stock > 0
                                        ? 'bg-green-100 text-green-700'
                                        : 'bg-red-100 text-red-600'"
                                    class="px-2.5 py-0.5 rounded-full text-xs font-semibold">
                                    {{ product.stock }}
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <!-- Footer -->
                <div v-if="!loading && products.length > 0" class="px-4 py-3 border-t border-slate-100 text-slate-400 text-xs">
                    Menampilkan {{ products.length }} produk
                </div>
            </div>

        </div>
    </div>
</template>