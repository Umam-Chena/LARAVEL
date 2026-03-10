<template>
  <div class="home-page" :class="{ 'sidebar-expanded': isSidebarExpanded }">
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

    <!-- ── Banner ── -->
    <div class="banner">
      <div class="banner-overlay"></div>
      <div class="banner-content">
        <p class="banner-sub">Selamat datang di</p>
        <h1 class="banner-title">Topik Book Store</h1>
        <p class="banner-tagline">Temukan buku favoritmu di sini</p>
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

    <!-- ── Flash Sale ── -->
    <div class="section flash-section" v-if="flashProducts.length">
      <div class="flash-header">
        <h2 class="section-title flash-title">Flash Sale</h2>
        <div class="flash-timer">
          <span class="timer-dot"></span>
          <span class="timer-text">{{ timerDisplay }}</span>
        </div>
      </div>
      <div class="flash-scroll-wrapper">
        <div class="flash-list">
          <div
            v-for="book in flashProducts"
            :key="'flash-' + book.id"
            class="book-card flash-card"
            @click="openBookModal(book)"
          >
            <div class="flash-badge">FLASH SALE</div>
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
import { ref, computed, onMounted, onUnmounted } from 'vue'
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
const searchQuery      = ref<string>('')
const selectedCategory = ref<number | null>(null)
const categories       = ref<Category[]>([])
const products         = ref<Product[]>([])
const loading          = ref<boolean>(true)
const flashProducts    = ref<Product[]>([])

const isSidebarExpanded= ref<boolean>(false)

const selectedBook = ref<Product | null>(null)
const isModalOpen  = ref<boolean>(false)

let flashEndTime   = Date.now() + 15 * 60 * 1000
const timerDisplay = ref<string>('')
let timerInterval: ReturnType<typeof setInterval> | null  = null

// ── Fetch ──
async function fetchCategories() {
  try {
    const res = await axios.get(`${API_BASE}/categories`)
    // response: { data: [...] }
    categories.value = res.data.data
  } catch (e) {
    console.error('Gagal fetch kategori', e)
  }
}

async function fetchProducts() {
  loading.value = true
  try {
    const res = await axios.get(`${API_BASE}/products?all=true`)
    // When ?all=true is used, the response structure is just { data: [...] }
    const list = res.data.data
    products.value = list

    // 5 produk random untuk flash sale
    const shuffled = [...list].sort(() => Math.random() - 0.5)
    flashProducts.value = shuffled.slice(0, 5)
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
  searchQuery.value = ''
}

function handleSearch() {
  if (searchQuery.value.trim()) {
    router.get('/semua-buku', { search: searchQuery.value })
  }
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

// ── Timer countdown ──
function updateTimer() {
  const remaining = flashEndTime - Date.now()
  if (remaining <= 0) {
    flashEndTime = Date.now() + 15 * 60 * 1000
  }
  const r = Math.max(0, remaining)
  const h = Math.floor(r / 3600000).toString().padStart(2, '0')
  const m = Math.floor((r % 3600000) / 60000).toString().padStart(2, '0')
  const s = Math.floor((r % 60000) / 1000).toString().padStart(2, '0')
  timerDisplay.value = `${h}:${m}:${s}`
}

// ── Lifecycle ──
onMounted(async () => {
  await Promise.all([fetchCategories(), fetchProducts()])
  updateTimer()
  timerInterval = setInterval(updateTimer, 1000)
})

onUnmounted(() => clearInterval(timerInterval!))
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Playfair+Display:wght@700;900&display=swap');

.home-page {
  font-family: 'Nunito', sans-serif;
  background: #d4f5f0;
  min-height: 100vh;
  padding: 20px 24px 48px 88px;
  color: #1a2744;
  transition: padding-left 0.32s cubic-bezier(0.4, 0, 0.2, 1);
}

.home-page.sidebar-expanded {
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

/* ── Banner ── */
.banner {
  position: relative;
  height: 180px;
  border-radius: 20px;
  overflow: hidden;
  margin-bottom: 28px;
  background: linear-gradient(135deg, #1e4fa3 0%, #2563c4 40%, #4a9edd 100%);
  box-shadow: 0 8px 32px rgba(37, 99, 196, 0.25);
}

.banner-overlay {
  position: absolute;
  inset: 0;
  background:
    radial-gradient(ellipse at 80% 50%, rgba(255,255,255,0.08) 0%, transparent 60%),
    repeating-linear-gradient(
      45deg,
      transparent,
      transparent 30px,
      rgba(255,255,255,0.03) 30px,
      rgba(255,255,255,0.03) 31px
    );
}

.banner-content {
  position: relative;
  z-index: 1;
  height: 100%;
  display: flex;
  flex-direction: column;
  justify-content: center;
  padding: 0 40px;
}

.banner-sub {
  font-size: 13px;
  font-weight: 600;
  color: rgba(255,255,255,0.7);
  margin: 0 0 4px;
  letter-spacing: 0.06em;
  text-transform: uppercase;
}

.banner-title {
  font-family: 'Playfair Display', serif;
  font-size: 42px;
  font-weight: 900;
  color: #ffffff;
  margin: 0 0 6px;
  line-height: 1.1;
}

.banner-tagline {
  font-size: 14px;
  color: rgba(255,255,255,0.65);
  margin: 0;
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

/* ── Flash Sale ── */
.flash-section {
  background: #fff0f4;
  border-radius: 20px;
  padding: 20px;
  border: 1.5px solid rgba(255, 61, 110, 0.12);
}

.flash-header {
  display: flex;
  align-items: center;
  gap: 14px;
  margin-bottom: 16px;
}

.flash-title {
  margin: 0;
  color: #ff3d6e;
}

.flash-timer {
  display: flex;
  align-items: center;
  gap: 6px;
  background: #ff3d6e;
  color: #fff;
  border-radius: 20px;
  padding: 4px 14px;
  font-size: 13px;
  font-weight: 800;
  letter-spacing: 0.04em;
}

.timer-dot {
  width: 7px;
  height: 7px;
  min-width: 7px;
  border-radius: 50%;
  background: #fff;
  animation: blink 1s infinite;
}

@keyframes blink {
  0%, 100% { opacity: 1; }
  50%       { opacity: 0.3; }
}

.flash-scroll-wrapper {
  overflow-x: auto;
  padding-bottom: 6px;
}

.flash-scroll-wrapper::-webkit-scrollbar { height: 4px; }
.flash-scroll-wrapper::-webkit-scrollbar-track { background: transparent; }
.flash-scroll-wrapper::-webkit-scrollbar-thumb {
  background: rgba(255, 61, 110, 0.3);
  border-radius: 2px;
}

.flash-list {
  display: flex;
  gap: 14px;
  width: max-content;
}

/* ── Book Card ── */
.book-card {
  position: relative;
  background: #ffffff;
  border-radius: 14px;
  overflow: hidden;
  box-shadow: 0 3px 14px rgba(37, 99, 196, 0.1);
  transition: transform 0.22s, box-shadow 0.22s;
  width: 130px;
  flex-shrink: 0;
  cursor: pointer;
}

.book-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 10px 28px rgba(37, 99, 196, 0.18);
}

.flash-card {
  border: 2px solid rgba(255, 61, 110, 0.35);
}

.flash-badge {
  position: absolute;
  top: 8px;
  left: 8px;
  background: #ff3d6e;
  color: #fff;
  font-size: 9px;
  font-weight: 900;
  line-height: 1.3;
  padding: 4px 7px;
  border-radius: 6px;
  text-align: center;
  z-index: 2;
  letter-spacing: 0.04em;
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
  font-size: 12px;
  font-weight: 700;
  color: #1a2744;
  margin: 0 0 4px;
  display: -webkit-box;
  -webkit-box-orient: vertical;
  overflow: hidden;
  line-height: 1.35;
}

.book-price {
  font-size: 12px;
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
  padding: 4px 10px;
  font-family: 'Nunito', sans-serif;
  font-size: 11px;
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
  grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
  gap: 16px;
}

/* ── Skeleton ── */
.skeleton {
  background: linear-gradient(90deg, #dce6f0 25%, #eaf2fb 50%, #dce6f0 75%);
  background-size: 200% 100%;
  animation: shimmer 1.4s infinite;
  border-radius: 14px;
  height: 200px;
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