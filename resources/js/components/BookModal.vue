<template>
  <Transition name="modal">
    <div v-if="isOpen" class="modal-overlay" @click.self="closeModal">
      <div class="modal-container">
        <button class="close-btn" @click="closeModal">
          <svg class="close-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
        
        <div v-if="book" class="modal-content">
          <div class="modal-left">
            <div class="modal-cover">
              <img v-if="book.image" :src="book.image" :alt="book.name" class="cover-img" />
              <div v-else class="cover-placeholder"></div>
            </div>
          </div>
          
          <div class="modal-right">
            <h2 class="book-title">{{ book.name }}</h2>
            <p class="book-price">Rp {{ formatPrice(book.price) }}</p>
            
            <div class="book-meta">
              <span class="meta-chip">Stok: {{ book.stock }}</span>
            </div>
            
            <div class="book-desc-section">
              <h3 class="desc-heading">Deskripsi Buku</h3>
              <p class="book-desc">{{ book.description || 'Tidak ada deskripsi yang tersedia untuk buku ini.' }}</p>
            </div>
            
            <div class="modal-actions">
              <button class="btn-primary add-to-cart-btn" @click="addToCart(book)">
                Tambah ke Keranjang
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </Transition>
</template>

<script setup lang="ts">
import { type Product } from '../store/cartStore'

const props = defineProps<{
  book: Product | null;
  isOpen: boolean;
}>()

const emit = defineEmits<{
  (e: 'update:isOpen', val: boolean): void
  (e: 'add-to-cart', book: Product): void
}>()

function closeModal() {
  emit('update:isOpen', false)
}

function formatPrice(price: string | number) {
  return Number(price).toLocaleString('id-ID')
}

function addToCart(book: Product) {
  emit('add-to-cart', book)
  closeModal()
}
</script>

<style scoped>
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  background-color: rgba(26, 39, 68, 0.6);
  backdrop-filter: blur(4px);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1000;
  padding: 20px;
}

.modal-container {
  background: #ffffff;
  border-radius: 24px;
  width: 100%;
  max-width: 760px;
  max-height: 90vh;
  overflow-y: auto;
  position: relative;
  box-shadow: 0 20px 60px rgba(26, 39, 68, 0.2);
}

.close-btn {
  position: absolute;
  top: 16px;
  right: 16px;
  background: #f0f4f8;
  border: none;
  width: 36px;
  height: 36px;
  border-radius: 50%;
  display: flex;
  justify-content: center;
  align-items: center;
  cursor: pointer;
  color: #6b7a99;
  transition: all 0.2s;
  z-index: 10;
}

.close-btn:hover {
  background: #e2e8f0;
  color: #1a2744;
}

.close-icon {
  width: 20px;
  height: 20px;
}

.modal-content {
  display: flex;
  flex-direction: column;
}

@media (min-width: 640px) {
  .modal-content {
    flex-direction: row;
  }
}

.modal-left {
  padding: 32px;
  background: #f8fafc;
  display: flex;
  justify-content: center;
  align-items: center;
  border-radius: 24px 24px 0 0;
}

@media (min-width: 640px) {
  .modal-left {
    width: 40%;
    border-radius: 24px 0 0 24px;
    padding: 40px;
  }
}

.modal-cover {
  width: 100%;
  max-width: 200px;
  aspect-ratio: 3/4;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 10px 30px rgba(26, 39, 68, 0.15);
}

.cover-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.cover-placeholder {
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

.modal-right {
  padding: 32px;
  flex: 1;
  display: flex;
  flex-direction: column;
}

@media (min-width: 640px) {
  .modal-right {
    padding: 40px 40px 40px 24px;
  }
}

.book-title {
  font-family: 'Playfair Display', serif;
  font-size: 28px;
  font-weight: 800;
  color: #1a2744;
  margin: 0 0 8px;
  line-height: 1.2;
}

.book-price {
  font-size: 22px;
  font-weight: 800;
  color: #2563c4;
  margin: 0 0 16px;
}

.book-meta {
  display: flex;
  gap: 12px;
  margin-bottom: 24px;
}

.meta-chip {
  background: #eaf2fb;
  color: #2563c4;
  padding: 6px 14px;
  border-radius: 50px;
  font-size: 13px;
  font-weight: 700;
}

.book-desc-section {
  flex: 1;
  margin-bottom: 32px;
}

.desc-heading {
  font-size: 15px;
  font-weight: 800;
  color: #1a2744;
  margin: 0 0 8px;
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

.book-desc {
  font-size: 15px;
  color: #6b7a99;
  line-height: 1.6;
  margin: 0;
  white-space: pre-wrap;
}

.modal-actions {
  margin-top: auto;
}

.btn-primary {
  width: 100%;
  background: #2563c4;
  color: #fff;
  border: none;
  border-radius: 50px;
  padding: 14px 24px;
  font-family: 'Nunito', sans-serif;
  font-weight: 800;
  font-size: 16px;
  cursor: pointer;
  transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
  box-shadow: 0 4px 14px rgba(37, 99, 196, 0.25);
}

.btn-primary:hover {
  background: #1e4fa3;
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(37, 99, 196, 0.35);
}

/* Modal Transitions */
.modal-enter-active,
.modal-leave-active {
  transition: opacity 0.3s ease;
}

.modal-enter-from,
.modal-leave-to {
  opacity: 0;
}

.modal-enter-active .modal-container {
  animation: slide-up 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}

.modal-leave-active .modal-container {
  animation: slide-down 0.2s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

@keyframes slide-up {
  from {
    opacity: 0;
    transform: translateY(30px) scale(0.95);
  }
  to {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
}

@keyframes slide-down {
  from {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
  to {
    opacity: 0;
    transform: translateY(20px) scale(0.95);
  }
}
</style>
