<script setup lang="ts">
import axios from 'axios';
import { ref, onMounted } from 'vue';

defineEmits(['go-to-crud']);

interface Product {
    id: number;
    name: string;
    description?: string | null;
    price: number;
    stock: number;
    image?: string | null;
}

const products = ref<Product[]>([]);
const loading = ref(true);
const meta = ref(null);

const getProducts = async () => {
    loading.value = true;
    try {
        const res = await axios.get('/api/products');
        products.value = res.data.data;
        meta.value = res.data.meta ?? null;
    } catch (e) {
        console.error(e);
    } finally {
        loading.value = false;
    }
};

const formatPrice = (price: number) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(price);

onMounted(getProducts);
</script>

<template>
    <div class="min-h-screen bg-gradient-to-br from-slate-100 to-blue-50 p-8">
        <div class="mx-auto max-w-6xl">
            <!-- Header -->
            <div class="mb-8 flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-slate-800">Daftar Produk</h1>
                    <p class="mt-1 text-sm text-slate-500">Lihat semua produk yang tersedia di database</p>
                </div>
                <button
                    @click="$emit('go-to-crud')"
                    class="flex items-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 font-semibold text-white shadow-lg shadow-blue-200 transition-all hover:bg-blue-700 active:scale-95"
                >
                    Kelola Produk
                </button>
            </div>

            <!-- Table Card -->
            <div class="overflow-hidden rounded-2xl bg-white shadow-md">
                <!-- Loading -->
                <div v-if="loading" class="flex items-center justify-center py-20 text-slate-400">
                    <svg class="mr-3 h-7 w-7 animate-spin text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                    </svg>
                    Memuat data...
                </div>

                <!-- Empty -->
                <div v-else-if="products.length === 0" class="flex flex-col items-center justify-center py-20 text-slate-400">
                    <span class="mb-3 text-5xl">🗃️</span>
                    <p class="text-lg font-medium">Belum ada produk</p>
                    <p class="mt-1 text-sm">Tambahkan produk melalui halaman CRUD</p>
                </div>

                <!-- Table -->
                <table v-else class="w-full text-left text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50">
                        <tr>
                            <th class="w-12 px-4 py-3 font-semibold text-slate-500">#</th>
                            <th class="w-20 px-4 py-3 font-semibold text-slate-500">Gambar</th>
                            <th class="px-4 py-3 font-semibold text-slate-500">Nama Produk</th>
                            <th class="px-4 py-3 font-semibold text-slate-500">Deskripsi</th>
                            <th class="px-4 py-3 font-semibold text-slate-500">Harga</th>
                            <th class="px-4 py-3 text-center font-semibold text-slate-500">Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="(product, index) in products"
                            :key="product.id"
                            class="border-b border-slate-100 transition-colors hover:bg-blue-50"
                        >
                            <td class="px-4 py-3 font-mono text-slate-400">{{ index + 1 }}</td>

                            <td class="px-4 py-3">
                                <img
                                    v-if="product.image"
                                    :src="product.image"
                                    class="h-14 w-14 rounded-lg border border-slate-100 object-cover shadow-sm"
                                />
                                <div v-else class="flex h-14 w-14 items-center justify-center rounded-lg bg-slate-100 text-xl text-slate-300">🖼️</div>
                            </td>

                            <td class="px-4 py-3 font-semibold text-slate-800">{{ product.name }}</td>
                            <td class="max-w-xs truncate px-4 py-3 text-slate-500">{{ product.description ?? '-' }}</td>
                            <td class="px-4 py-3 font-semibold text-green-700">{{ formatPrice(product.price) }}</td>

                            <td class="px-4 py-3 text-center">
                                <span
                                    :class="product.stock > 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600'"
                                    class="rounded-full px-2.5 py-0.5 text-xs font-semibold"
                                >
                                    {{ product.stock }}
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <!-- Footer -->
                <div v-if="!loading && products.length > 0" class="border-t border-slate-100 px-4 py-3 text-xs text-slate-400">
                    Menampilkan {{ products.length }} produk
                </div>
            </div>
        </div>
    </div>
</template>
