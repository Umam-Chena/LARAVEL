<template>
  <div class="profile-page" :class="{ 'sidebar-expanded': isSidebarExpanded }">
    <Sidebar @expanded="val => isSidebarExpanded = val" />

    <div class="profile-container">

      <!-- ── Top Section: Profile + Status ── -->
      <div class="top-section">

        <!-- Profile Info Card -->
        <div class="profile-card">
          <div class="profile-card-inner">
            <div class="avatar-section">
              <div class="avatar-circle">
                <svg class="avatar-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v1.2c0 .7.5 1.2 1.2 1.2h16.8c.7 0 1.2-.5 1.2-1.2v-1.2c0-3.2-6.4-4.8-9.6-4.8z"/>
                </svg>
              </div>
            </div>

            <div class="info-section">
              <h1 class="profile-username">{{ userName }}</h1>

              <div class="info-grid">
                <div class="info-row">
                  <span class="info-label">Nama:</span>
                  <span class="info-value">{{ userName }}</span>
                </div>
                <div class="info-row">
                  <span class="info-label">Email:</span>
                  <span class="info-value">{{ userEmail }}</span>
                </div>
              </div>

              <div class="bio-section">
                <span class="info-label">Bio:</span>
                <p class="bio-text">"{{ userBio }}"</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Quick Actions Card (Replaces Status Akun) -->
        <div class="status-card">
          <h2 class="status-title">Aksi Cepat</h2>
          <div class="status-content action-buttons">
            <Link href="/kelola-produk" class="action-btn">
              <span class="action-text">Kelola Produk</span>
              <svg class="action-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
              </svg>
            </Link>
            
            <Link href="/kelola-kategori" class="action-btn">
              <span class="action-text">Kategori</span>
              <svg class="action-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
              </svg>
            </Link>
          </div>
        </div>
      </div>

      <!-- ── Bottom Section: Purchase History ── -->
      <div class="history-card">
        <h2 class="history-title">Histori pembelian</h2>

        <div v-if="loadingOrders" class="history-loading">
          <p>Memuat histori...</p>
        </div>

        <div v-else-if="orders.length === 0" class="history-empty">
          <p>Belum ada riwayat pembelian.</p>
        </div>

        <div v-else class="timeline">
          <div v-for="(order, index) in orders" :key="order.id" class="timeline-item">
            <div class="timeline-marker">
              <div class="marker-circle">
                <svg class="marker-check" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                </svg>
              </div>
              <div v-if="index < orders.length - 1" class="timeline-line"></div>
            </div>

            <div class="timeline-content">
              <h4 class="timeline-date">{{ formatDate(order.created_at) }}</h4>
              <p class="timeline-detail">
                Berhasil membeli {{ order.total_books }} buku: <span class="book-list">{{ order.book_names.join(', ') }}</span>
              </p>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { Link } from '@inertiajs/vue3'
import axios from 'axios'
import Sidebar from '../components/Sidebar.vue'

const isSidebarExpanded = ref<boolean>(false)

// User info (static for now, no auth)
const userName = ref('User')
const userEmail = ref('user@example.com')
const userBio = ref('Selamat datang di toko buku online!')

interface OrderHistory {
  id: number
  order_number: string
  total_price: number
  created_at: string
  total_books: number
  book_names: string[]
}

const orders = ref<OrderHistory[]>([])
const loadingOrders = ref<boolean>(true)

function formatDate(dateString: string): string {
  const date = new Date(dateString)
  const options: Intl.DateTimeFormatOptions = {
    weekday: 'long',
    day: 'numeric',
    month: 'long',
    year: 'numeric',
  }
  return date.toLocaleDateString('id-ID', options)
}

async function fetchProfile() {
  try {
    const response = await axios.get('/api/profile')
    if (response.data.success) {
      orders.value = response.data.orders
    }
  } catch (error) {
    console.error('Error fetching profile:', error)
  } finally {
    loadingOrders.value = false
  }
}

onMounted(() => {
  fetchProfile()
})
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Playfair+Display:wght@700;800;900&display=swap');

.profile-page {
  font-family: 'Nunito', sans-serif;
  background: #d4f5f0;
  min-height: 100vh;
  padding: 40px 24px 48px 88px;
  color: #1a2744;
  transition: padding-left 0.32s cubic-bezier(0.4, 0, 0.2, 1);
}

.profile-page.sidebar-expanded {
  padding-left: 244px;
}

.profile-container {
  max-width: 960px;
  margin: 0 auto;
  display: flex;
  flex-direction: column;
  gap: 24px;
}

/* ── Top Section ── */
.top-section {
  display: flex;
  gap: 24px;
}

/* ── Profile Card ── */
.profile-card {
  flex: 1;
  background: #5b9bd5;
  border-radius: 24px;
  padding: 36px;
  box-shadow: 0 10px 40px rgba(37, 99, 196, 0.15);
  color: #ffffff;
}

.profile-card-inner {
  display: flex;
  gap: 32px;
  align-items: flex-start;
}

.avatar-section {
  flex-shrink: 0;
}

.avatar-circle {
  width: 120px;
  height: 120px;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.2);
  border: 3px solid rgba(255, 255, 255, 0.4);
  display: flex;
  align-items: center;
  justify-content: center;
}

.avatar-icon {
  width: 60px;
  height: 60px;
  color: rgba(255, 255, 255, 0.7);
}

.info-section {
  flex: 1;
}

.profile-username {
  font-family: 'Playfair Display', serif;
  font-size: 28px;
  font-weight: 800;
  margin: 0 0 20px;
  color: #ffffff;
}

.info-grid {
  display: flex;
  flex-direction: column;
  gap: 8px;
  margin-bottom: 20px;
}

.info-row {
  display: flex;
  gap: 16px;
}

.info-label {
  font-weight: 700;
  font-size: 14px;
  color: rgba(255, 255, 255, 0.8);
  min-width: 80px;
}

.info-value {
  font-weight: 600;
  font-size: 14px;
  color: #ffffff;
}

.bio-section {
  margin-top: 8px;
}

.bio-text {
  font-size: 14px;
  font-style: italic;
  color: rgba(255, 255, 255, 0.9);
  margin: 6px 0 0;
  line-height: 1.5;
}

/* ── Status Card ── */
.status-card {
  width: 240px;
  flex-shrink: 0;
  background: #5b9bd5;
  border-radius: 24px;
  padding: 32px 24px;
  box-shadow: 0 10px 40px rgba(37, 99, 196, 0.15);
  color: #ffffff;
  display: flex;
  flex-direction: column;
  align-items: center;
}

.status-title {
  font-family: 'Playfair Display', serif;
  font-size: 22px;
  font-weight: 800;
  margin: 0 0 32px;
  text-align: center;
}

.status-content {
  flex: 1;
  display: flex;
  align-items: center;
  justify-content: center;
}

.status-content.action-buttons {
  flex-direction: column;
  gap: 32px;
  width: 100%;
  align-items: flex-start;
  padding-left: 8px;
}

.action-btn {
  display: flex;
  flex-direction: column;
  gap: 8px;
  text-decoration: none;
  color: #ffffff;
  transition: transform 0.1s, opacity 0.2s;
  cursor: pointer;
}

.action-btn:hover {
  transform: translateY(-2px);
  opacity: 0.9;
}

.action-text {
  font-family: 'Nunito', sans-serif;
  font-weight: 700;
  font-size: 16px;
  color: #ffffff;
}

.action-icon {
  width: 20px;
  height: 20px;
  color: #ffffff;
}

/* ── History Card ── */
.history-card {
  background: #5b9bd5;
  border-radius: 24px;
  padding: 36px;
  box-shadow: 0 10px 40px rgba(37, 99, 196, 0.15);
  color: #ffffff;
}

.history-title {
  font-family: 'Playfair Display', serif;
  font-size: 26px;
  font-weight: 800;
  margin: 0 0 28px;
}

.history-loading,
.history-empty {
  text-align: center;
  padding: 32px 0;
  color: rgba(255, 255, 255, 0.7);
  font-size: 15px;
}

/* ── Timeline ── */
.timeline {
  display: flex;
  flex-direction: column;
}

.timeline-item {
  display: flex;
  gap: 20px;
}

.timeline-marker {
  display: flex;
  flex-direction: column;
  align-items: center;
  flex-shrink: 0;
}

.marker-circle {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.2);
  border: 2px solid rgba(255, 255, 255, 0.45);
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

.marker-check {
  width: 18px;
  height: 18px;
  color: #a8f0c6;
}

.timeline-line {
  width: 2px;
  flex: 1;
  min-height: 24px;
  background: rgba(255, 255, 255, 0.3);
}

.timeline-content {
  padding-bottom: 28px;
  flex: 1;
}

.timeline-date {
  font-size: 15px;
  font-weight: 800;
  margin: 0 0 4px;
  color: #ffffff;
  line-height: 1.2;
  padding-top: 6px;
}

.timeline-detail {
  font-size: 13px;
  color: rgba(255, 255, 255, 0.85);
  margin: 0;
  line-height: 1.5;
}

.book-list {
  font-weight: 400;
  color: rgba(255, 255, 255, 0.75);
}

/* ── Responsive ── */
@media (max-width: 768px) {
  .top-section {
    flex-direction: column;
  }

  .status-card {
    width: 100%;
  }

  .profile-card-inner {
    flex-direction: column;
    align-items: center;
    text-align: center;
  }

  .info-row {
    justify-content: center;
  }

  .profile-page {
    padding: 24px 16px 40px 80px;
  }
}
</style>
