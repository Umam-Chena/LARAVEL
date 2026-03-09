<template>
  <div class="cart-page" :class="{ 'sidebar-expanded': isSidebarExpanded }">
    <Sidebar @expanded="val => isSidebarExpanded = val" />

    <div class="cart-container">
      <h1 class="page-title">Keranjang Belanja</h1>

      <div v-if="cartItems.length === 0" class="empty-state">
        <div class="empty-icon-wrapper">
          <svg class="empty-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
          </svg>
        </div>
        <h2 class="empty-title">Keranjangmu Masih Kosong</h2>
        <p class="empty-subtitle">Sepertinya kamu belum menambahkan buku apa pun ke keranjang. Yuk temukan buku favoritmu sekarang!</p>
        <Link href="/semua-buku" class="btn-primary">Mulai Belanja</Link>
      </div>

      <div v-else class="cart-content">
        <div class="cart-items-section">
          <div v-for="item in cartItems" :key="item.id" class="cart-item">
            <div class="item-cover">
              <img v-if="item.image" :src="item.image" :alt="item.name" class="cover-img" />
              <div v-else class="cover-placeholder"></div>
            </div>
            <div class="item-details">
              <h3 class="item-name">{{ item.name }}</h3>
              <p class="item-price">Rp {{ formatPrice(item.price) }}</p>
            </div>
            
            <div class="item-actions">
              <div class="qty-control">
                <button class="qty-btn" @click="updateQuantity(item.id, item.quantity - 1)" :disabled="item.quantity <= 1">−</button>
                <span class="qty-display">{{ item.quantity }}</span>
                <button class="qty-btn" @click="updateQuantity(item.id, item.quantity + 1)" :disabled="item.quantity >= item.stock">+</button>
              </div>
              <button class="remove-btn" @click="removeFromCart(item.id)">
                <svg class="remove-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
              </button>
            </div>
          </div>
        </div>

        <div class="cart-summary">
          <h3 class="summary-title">Ringkasan Belanja</h3>
          
          <div class="summary-row">
            <span>Total Harga ({{ totalItems }} barang)</span>
            <span class="summary-value">Rp {{ formatPrice(totalPrice) }}</span>
          </div>
          
          <hr class="summary-divider" />
          
          <div class="summary-row total-row">
            <span>Total Pembayaran</span>
            <span class="summary-total">Rp {{ formatPrice(totalPrice) }}</span>
          </div>

          <button class="btn-primary checkout-btn" @click="handleCheckout" :disabled="isProcessing">
            {{ isProcessing ? 'Memproses...' : 'Beli Sekarang' }}
          </button>
        </div>
      </div>

    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'
import { Link } from '@inertiajs/vue3'
import axios from 'axios'
import Sidebar from '../components/Sidebar.vue'
import { cartItems, removeFromCart, updateQuantity, clearCart } from '../store/cartStore'

const isSidebarExpanded = ref<boolean>(false)
const isProcessing = ref<boolean>(false)

const totalItems = computed(() => {
  return cartItems.value.reduce((sum, item) => sum + item.quantity, 0)
})

const totalPrice = computed(() => {
  return cartItems.value.reduce((sum, item) => {
    return sum + (Number(item.price) * item.quantity)
  }, 0)
})

function formatPrice(price: string | number) {
  return Number(price).toLocaleString('id-ID')
}

async function handleCheckout() {
  if (cartItems.value.length === 0) return
  
  isProcessing.value = true
  
  try {
    const payload = {
      items: cartItems.value.map(item => ({
        id: item.id,
        name: item.name,
        price: item.price,
        quantity: item.quantity
      }))
    }
    
    const response = await axios.post('/api/checkout', payload)
    
    if (response.data.success && response.data.payment_url) {
      clearCart()
      window.location.href = response.data.payment_url
    } else {
      alert('Gagal mendapatkan url pembayaran.')
      isProcessing.value = false
    }
  } catch (error) {
    console.error('Checkout error:', error)
    alert('Terjadi kesalahan saat memproses pembayaran.')
    isProcessing.value = false
  }
}
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Playfair+Display:wght@700;900&display=swap');

.cart-page {
  font-family: 'Nunito', sans-serif;
  background: #d4f5f0; /* Keeping consistent with HomePage background */
  min-height: 100vh;
  padding: 40px 24px 48px 88px;
  color: #1a2744;
  transition: padding-left 0.32s cubic-bezier(0.4, 0, 0.2, 1);
  display: flex;
  justify-content: center;
  align-items: flex-start;
}

.cart-page.sidebar-expanded {
  padding-left: 244px;
}

.cart-container {
  width: 100%;
  max-width: 800px;
  background: #ffffff;
  border-radius: 24px;
  padding: 40px;
  box-shadow: 0 10px 40px rgba(37, 99, 196, 0.08);
}

.page-title {
  font-family: 'Playfair Display', serif;
  font-size: 32px;
  font-weight: 800;
  color: #1a2744;
  margin: 0 0 32px;
  text-align: center;
  position: relative;
}

.page-title::after {
  content: '';
  position: absolute;
  bottom: -10px;
  left: 50%;
  transform: translateX(-50%);
  width: 60px;
  height: 4px;
  background: #ff3d6e;
  border-radius: 2px;
}

/* ── Empty State ── */
.empty-state {
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
  padding: 60px 20px;
}

.empty-icon-wrapper {
  width: 120px;
  height: 120px;
  background: #eaf2fb;
  border-radius: 50%;
  display: flex;
  justify-content: center;
  align-items: center;
  margin-bottom: 24px;
  color: #2563c4;
}

.empty-icon {
  width: 60px;
  height: 60px;
}

.empty-title {
  font-size: 24px;
  font-weight: 800;
  margin: 0 0 12px;
  color: #1a2744;
}

.empty-subtitle {
  font-size: 16px;
  color: #6b7a99;
  max-width: 400px;
  line-height: 1.5;
  margin: 0 0 32px;
}

.btn-primary {
  display: inline-block;
  background: #2563c4;
  color: #fff;
  text-decoration: none;
  font-weight: 800;
  font-size: 16px;
  padding: 14px 32px;
  border-radius: 50px;
  transition: transform 0.2s, background 0.2s, box-shadow 0.2s;
  box-shadow: 0 4px 14px rgba(37, 99, 196, 0.25);
}

.btn-primary:hover {
  background: #1e4fa3;
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(37, 99, 196, 0.35);
}

/* ── Cart Content & Summary ── */
.cart-content {
  display: flex;
  flex-direction: column;
  gap: 32px;
}

@media (min-width: 900px) {
  .cart-container {
    max-width: 1000px;
  }
  .cart-content {
    flex-direction: row;
    align-items: flex-start;
  }
  .cart-items-section {
    flex: 1;
  }
  .cart-summary {
    width: 320px;
    position: sticky;
    top: 40px;
  }
}

.cart-item {
  display: flex;
  align-items: center;
  padding: 20px;
  background: #f8fafc;
  border-radius: 16px;
  margin-bottom: 16px;
  gap: 20px;
  transition: box-shadow 0.2s;
}

.cart-item:hover {
  box-shadow: 0 4px 12px rgba(26, 39, 68, 0.05);
}

.item-cover {
  width: 70px;
  aspect-ratio: 3/4;
  border-radius: 8px;
  overflow: hidden;
  flex-shrink: 0;
}

.cover-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.cover-placeholder {
  width: 100%;
  height: 100%;
  background: #eaf2fb;
}

.item-details {
  flex: 1;
}

.item-name {
  font-size: 16px;
  font-weight: 800;
  color: #1a2744;
  margin: 0 0 6px;
  line-height: 1.3;
}

.item-price {
  font-size: 15px;
  font-weight: 700;
  color: #2563c4;
  margin: 0;
}

.item-actions {
  display: flex;
  align-items: center;
  gap: 16px;
}

.qty-control {
  display: flex;
  align-items: center;
  background: #ffffff;
  border-radius: 50px;
  border: 1px solid #e2e8f0;
  padding: 4px;
}

.qty-btn {
  width: 28px;
  height: 28px;
  border-radius: 50%;
  border: none;
  background: transparent;
  color: #1a2744;
  font-size: 16px;
  font-weight: 700;
  cursor: pointer;
  display: flex;
  justify-content: center;
  align-items: center;
  transition: background 0.2s;
}

.qty-btn:hover:not(:disabled) {
  background: #eaf2fb;
  color: #2563c4;
}

.qty-btn:disabled {
  opacity: 0.3;
  cursor: not-allowed;
}

.qty-display {
  width: 32px;
  text-align: center;
  font-weight: 700;
  font-size: 14px;
  color: #1a2744;
}

.remove-btn {
  background: transparent;
  border: none;
  color: #ff3d6e;
  cursor: pointer;
  padding: 8px;
  border-radius: 50%;
  display: flex;
  justify-content: center;
  align-items: center;
  transition: background 0.2s;
}

.remove-btn:hover {
  background: #fff0f4;
}

.remove-icon {
  width: 20px;
  height: 20px;
}

/* ── Summary Card ── */
.cart-summary {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 20px;
  padding: 24px;
  box-shadow: 0 10px 30px rgba(37, 99, 196, 0.05);
}

.summary-title {
  font-size: 18px;
  font-weight: 800;
  color: #1a2744;
  margin: 0 0 20px;
}

.summary-row {
  display: flex;
  justify-content: space-between;
  font-size: 14px;
  color: #6b7a99;
  margin-bottom: 12px;
}

.summary-value {
  color: #1a2744;
  font-weight: 700;
}

.summary-divider {
  border: none;
  border-top: 1px dashed #e2e8f0;
  margin: 16px 0;
}

.total-row {
  font-size: 16px;
  font-weight: 800;
  color: #1a2744;
  margin-bottom: 24px;
}

.summary-total {
  color: #2563c4;
  font-size: 20px;
}

.checkout-btn {
  width: 100%;
}

.checkout-btn:disabled {
  opacity: 0.7;
  cursor: not-allowed;
  transform: none;
  box-shadow: none;
}
</style>
