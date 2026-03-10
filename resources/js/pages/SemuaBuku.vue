<template>
  <div class="semua-buku-page" :class="{ 'sidebar-expanded': isSidebarExpanded }">
    <Sidebar @expanded="val => isSidebarExpanded = val" />

    <!-- ── Search Bar ── -->
    <div class="search-wrapper">
      <div class="search-bar">
        <input
          v-model="searchQuery"
          @keyup.enter="handleSearch"
          type="text"
          placeholder="Cari berdasarkan judul buku, penulis, genre, dsb..."
          class="search-input"
        />
        <button @click="handleSearch" class="search-btn">Cari</button>
      </div>
    </div>

    <!-- ── Kategori ── -->
    <div class="section categories-section">
      <div class="category-list">
        <button
          class="cat-chip"
          :class="{ active: selectedCategory === null }"
          @click="selectCategory(null)"
        >Semua</button>
        <button
          v-for="cat in categories"
          :key="cat.id"
          class="cat-chip"
          :class="{ active: selectedCategory === cat.id }"
          @click="selectCategory(cat.id)"
        >{{ cat.name }}</button>
      </div>
    </div>

    <!-- ── Semua Buku ── -->
    <div class="section all-books-section">
      <h2 class="section-title">
        {{ selectedCategory !== null ? categories.find(c => c.id === selectedCategory!)?.name : 'Semua Buku' }}
      </h2>

      <div v-if="loading" class="books-grid">
        <div v-for="n in 8" :key="n" class="book-card skeleton"></div>
      </div>

      <div v-else-if="filteredProducts.length === 0" class="empty-state">
        <p>Tidak ada buku ditemukan.</p>
      </div>

      <div v-else class="books-grid">
        <div
          v-for="book in filteredProducts"
          :key="book.id"
          class="book-card"
          @click="openBookModal(book)"
        >
          <div class="book-cover">
            <img
              v-if="book.image"
              :src="book.image"
              :alt="book.name"
              class="book-img"
            />
            <div v-else class="book-img-placeholder"></div>
          </div>
          <div class="book-info">
            <p class="book-name">{{ book.name }}</p>
            <p class="book-price">Rp {{ formatPrice(book.price) }}</p>
          </div>
          <button class="add-btn" @click.stop="addToCart(book)">Tambah</button>
        </div>
      </div>
    </div>

    <!-- ── Book Detail Modal ── -->
    <BookModal
      :book="selectedBook"
      :isOpen="isModalOpen"
      @update:isOpen="isModalOpen = $event"
      @add-to-cart="addToCart"
    />

  </div>
</template>

<script setup lang="ts">
import axios from 'axios'
import { ref, computed, onMounted } from 'vue'
import { router } from '@inertiajs/vue3'
import Sidebar from '../components/Sidebar.vue'
import BookModal from '../components/BookModal.vue'
import { addToCart as storeAddToCart, type Product } from '../store/cartStore'

const API_BASE = import.meta.env.VITE_API_URL || 'http://localhost:8000/api'

// ── Interfaces ──
interface Category {
  id: number;
  name: string;
}

// ── State ──
// Initialize searchQuery from url params
const urlParams = new URLSearchParams(window.location.search)
const initialSearch = urlParams.get('search') || ''

const searchQuery      = ref<string>(initialSearch)
const selectedCategory = ref<number | null>(null)
const categories       = ref<Category[]>([])
const products         = ref<Product[]>([])
const loading          = ref<boolean>(true)

const isSidebarExpanded= ref<boolean>(false)

const selectedBook = ref<Product | null>(null)
const isModalOpen  = ref<boolean>(false)

// ── Fetch ──
async function fetchCategories() {
  try {
    const res = await axios.get(`${API_BASE}/categories`)
    categories.value = res.data.data
  } catch (e) {
    console.error('Gagal fetch kategori', e)
  }
}

async function fetchProducts() {
  loading.value = true
  try {
    const res = await axios.get(`${API_BASE}/products?all=true`)
    products.value = res.data.data || res.data // Handle variations in structure without pagination
  } catch (e) {
    console.error('Gagal fetch produk', e)
  } finally {
    loading.value = false
  }
}

// ── Computed ──
const filteredProducts = computed(() => {
  let list = products.value

  if (selectedCategory.value !== null) {
    list = list.filter(p => p.category_id === selectedCategory.value)
  }

  if (searchQuery.value.trim()) {
    const q = searchQuery.value.toLowerCase()
    list = list.filter(p => p.name.toLowerCase().includes(q))
  }

  return list
})

// ── Actions ──
function selectCategory(id: number | null) {
  selectedCategory.value = id
}

function handleSearch() {
  // If user searched, we can update the URL without fully reloading
  // or just navigate to this same page with the query to trigger visual change
  router.get('/semua-buku', { search: searchQuery.value }, { preserveState: true, replace: true })
}

function addToCart(book: Product) {
  storeAddToCart(book)
}

function openBookModal(book: Product) {
  selectedBook.value = book
  isModalOpen.value = true
}

function formatPrice(price: string | number) {
  return Number(price).toLocaleString('id-ID')
}

// ── Lifecycle ──
onMounted(async () => {
  await Promise.all([fetchCategories(), fetchProducts()])
})
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Playfair+Display:wght@700;900&display=swap');

.semua-buku-page {
  font-family: 'Nunito', sans-serif;
  background: #d4f5f0;
  min-height: 100vh;
  padding: 20px 24px 48px 88px;
  color: #1a2744;
  transition: padding-left 0.32s cubic-bezier(0.4, 0, 0.2, 1);
}

.semua-buku-page.sidebar-expanded {
  padding-left: 244px;
}

/* ── Search Bar ── */
.search-wrapper {
  margin-bottom: 20px;
}

.search-bar {
  display: flex;
  align-items: center;
  background: #ffffff;
  border-radius: 50px;
  padding: 8px 8px 8px 20px;
  box-shadow: 0 4px 20px rgba(37, 99, 196, 0.12);
  gap: 8px;
}

.search-input {
  flex: 1;
  border: none;
  outline: none;
  font-family: 'Nunito', sans-serif;
  font-size: 14px;
  color: #1a2744;
  background: transparent;
}

.search-input::placeholder {
  color: #aab4c8;
}

.search-btn {
  background: #2563c4;
  color: #fff;
  border: none;
  border-radius: 40px;
  padding: 9px 24px;
  font-family: 'Nunito', sans-serif;
  font-weight: 700;
  font-size: 14px;
  cursor: pointer;
  transition: background 0.2s, transform 0.15s;
}

.search-btn:hover {
  background: #1e4fa3;
  transform: scale(1.03);
}

/* ── Section ── */
.section {
  margin-bottom: 36px;
}

.section-title {
  font-family: 'Playfair Display', serif;
  font-size: 22px;
  font-weight: 700;
  color: #1a2744;
  margin: 0 0 16px;
}

/* ── Kategori ── */
.categories-section {
  margin-bottom: 28px;
}

.category-list {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}

.cat-chip {
  background: #ffffff;
  border: 2px solid transparent;
  border-radius: 50px;
  padding: 7px 18px;
  font-family: 'Nunito', sans-serif;
  font-size: 13px;
  font-weight: 700;
  color: #6b7a99;
  cursor: pointer;
  transition: all 0.2s;
  box-shadow: 0 2px 8px rgba(37,99,196,0.07);
}

.cat-chip:hover {
  border-color: #2563c4;
  color: #2563c4;
}

.cat-chip.active {
  background: #2563c4;
  color: #ffffff;
  border-color: #2563c4;
}

/* ── Book Card ── */
.book-card {
  position: relative;
  background: #ffffff;
  border-radius: 14px;
  overflow: hidden;
  box-shadow: 0 3px 14px rgba(37, 99, 196, 0.1);
  transition: transform 0.22s, box-shadow 0.22s;
  flex-shrink: 0;
  cursor: pointer;
}

.book-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 10px 28px rgba(37, 99, 196, 0.18);
}

.book-cover {
  width: 100%;
  aspect-ratio: 3/4;
  overflow: hidden;
  background: #e8edf5;
}

.book-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.3s;
}

.book-card:hover .book-img {
  transform: scale(1.04);
}

.book-img-placeholder {
  width: 100%;
  height: 100%;
  background: repeating-linear-gradient(
    45deg,
    #dce4f0,
    #dce4f0 8px,
    #eaf0fa 8px,
    #eaf0fa 16px
  );
}

.book-info {
  padding: 10px 10px 36px;
}

.book-name {
  font-size: 14px;
  font-weight: 700;
  color: #1a2744;
  margin: 0 0 4px;
  display: -webkit-box;
  -webkit-box-orient: vertical;
  overflow: hidden;
  line-height: 1.35;
}

.book-price {
  font-size: 14px;
  font-weight: 800;
  color: #2563c4;
  margin: 0;
}

.add-btn {
  position: absolute;
  bottom: 8px;
  right: 8px;
  background: #2563c4;
  color: #fff;
  border: none;
  border-radius: 20px;
  padding: 6px 14px;
  font-family: 'Nunito', sans-serif;
  font-size: 12px;
  font-weight: 700;
  cursor: pointer;
  transition: background 0.2s, transform 0.15s;
}

.add-btn:hover {
  background: #1e4fa3;
  transform: scale(1.05);
}

/* ── Books Grid ── */
.books-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
  gap: 20px;
}

/* ── Skeleton ── */
.skeleton {
  background: linear-gradient(90deg, #dce6f0 25%, #eaf2fb 50%, #dce6f0 75%);
  background-size: 200% 100%;
  animation: shimmer 1.4s infinite;
  border-radius: 14px;
  height: 240px;
  box-shadow: none;
}

@keyframes shimmer {
  0%   { background-position: 200% 0; }
  100% { background-position: -200% 0; }
}

/* ── Empty ── */
.empty-state {
  text-align: center;
  padding: 48px 0;
  color: #6b7a99;
  font-size: 15px;
  font-weight: 600;
}
</style>
