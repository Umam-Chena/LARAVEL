<script setup lang="ts">
import { ref } from 'vue';
//import ProductCrud from './components/ProductCrud.vue';
//import ProductList from './components/ProductList.vue';


// 'list' = halaman daftar produk, 'crud' = halaman CRUD
const currentPage = ref('list');
</script>

<template>
    <div>
        <!-- Navigasi atas -->
        <nav class="flex items-center gap-4 border-b border-slate-200 bg-white px-8 py-3 shadow-sm">
            <button
                @click="currentPage = 'list'"
                :class="currentPage === 'list' ? 'bg-blue-600 text-white shadow-md' : 'text-slate-600 hover:bg-slate-100'"
                class="rounded-lg px-4 py-1.5 text-sm font-medium transition-all"
            >
                Daftar Produk
            </button>
            <button
                @click="currentPage = 'crud'"
                :class="currentPage === 'crud' ? 'bg-blue-600 text-white shadow-md' : 'text-slate-600 hover:bg-slate-100'"
                class="rounded-lg px-4 py-1.5 text-sm font-medium transition-all"
            >
                Kelola Produk
            </button>
        </nav>

        <!-- Konten halaman -->
        <ProductList v-if="currentPage === 'list'" @go-to-crud="currentPage = 'crud'" />

        <ProductCrud v-if="currentPage === 'crud'" />
    </div>
</template>
