<template>
  <div class="sidebar" :class="{ expanded: isExpanded }" @mouseenter="setExpanded(true)" @mouseleave="setExpanded(false)">

    <!-- Avatar User (link to profile) -->
    <div class="sidebar-avatar">
      <Link href="/profil" class="avatar-link">
        <div class="avatar-circle" :class="{ active: $page.url === '/profil' }">
          <span class="avatar-initials">{{ userInitials }}</span>
        </div>
      </Link>
    </div>

    <!-- Navigation Menu -->
    <nav class="sidebar-nav">
      <Link
        v-for="item in menuItems"
        :key="item.name"
        :href="item.path"
        class="nav-item"
        :class="{ 
          'router-link-exact-active': $page.url.split('?')[0] === item.path,
          'cart-ambient': item.name === 'cart' && cartItemCount > 0 
        }"
      >
        <div class="nav-content">
          <span class="nav-label">
            {{ item.label }}
          </span>
          <Transition name="fade-pop">
            <span v-if="item.name === 'cart' && cartItemCount > 0" class="cart-badge">
              {{ cartItemCount }}
            </span>
          </Transition>
        </div>
      </Link>
    </nav>

    <!-- Brand Name -->
    <div class="sidebar-brand">
      <span class="brand-text">Topik Book Store</span>
    </div>

  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'
import { Link } from '@inertiajs/vue3'
import { cartItems } from '../store/cartStore'

const emit = defineEmits<{
  (e: 'expanded', val: boolean): void
}>()

const isExpanded = ref(false)

const cartItemCount = computed(() => {
  return cartItems.value.reduce((total, item) => total + item.quantity, 0)
})

function setExpanded(val: boolean) {
  isExpanded.value = val
  emit('expanded', val)
}

const userInitials = ref('T')

const menuItems = [
  { name: 'beranda',  label: 'Beranda',   path: '/'         },
  { name: 'semua buku', label: 'Semua Buku',  path: '/semua-buku'  },
  { name: 'cart',     label: 'Keranjang', path: '/cart'      },
]
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap');

/* ── Base ── */
.sidebar {
  font-family: 'Nunito', sans-serif;
  position: fixed;
  left: 0;
  top: 0;
  height: 100vh;
  width: 64px;
  background: linear-gradient(180deg, #2563c4 0%, #1e4fa3 100%);
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  padding: 24px 0;
  z-index: 100;
  overflow: hidden;
  transition: width 0.32s cubic-bezier(0.4, 0, 0.2, 1);
  box-shadow: 4px 0 24px rgba(30, 79, 163, 0.25);
  border-radius: 0 40px 40px 0;
}

.sidebar.expanded {
  width: 220px;
}

/* ── Avatar ── */
.sidebar-avatar {
  width: 100%;
  display: flex;
  justify-content: center;
  padding: 0 12px;
  margin-bottom: 36px;
}

.avatar-link {
  text-decoration: none;
}

.avatar-circle {
  width: 40px;
  height: 40px;
  min-width: 40px;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.15);
  border: 2px solid rgba(255, 255, 255, 0.35);
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: background 0.2s, border-color 0.2s;
}

.avatar-circle:hover,
.avatar-circle.active {
  background: rgba(255, 255, 255, 0.28);
  border-color: rgba(255, 255, 255, 0.65);
}

.avatar-initials {
  font-size: 15px;
  font-weight: 800;
  color: #ffffff;
  line-height: 1;
  user-select: none;
}

/* ── Nav ── */
.sidebar-nav {
  width: 100%;
  display: flex;
  flex-direction: column;
  gap: 8px;
  padding: 0;
}

.sidebar.expanded .sidebar-nav {
  padding: 0 0 0 16px;
}

.nav-item {
  position: relative;
  display: flex;
  align-items: center;
  padding: 14px 20px;
  border-radius: 30px 0 0 30px;
  text-decoration: none;
  color: rgba(255, 255, 255, 0.72);
  transition: background 0.2s, color 0.2s;
  white-space: nowrap;
}

.nav-item:hover,
.nav-item.router-link-exact-active {
  background: rgba(255, 255, 255, 0.16);
  color: #ffffff;
}

/* Base shape of nav items when collapsed: limit width to make a circle */
.sidebar:not(.expanded) .nav-item {
  width: 44px;
  height: 44px;
  padding: 0;
  justify-content: center;
  border-radius: 50%;
  margin: 0 auto;
}

/* Reset to pill shape when expanded */
.sidebar.expanded .nav-item {
  width: 100%;
  height: auto;
  padding: 14px 20px;
  border-radius: 30px 0 0 30px;
  margin: 0;
}

.nav-label {
  font-size: 15px;
  font-weight: 700;
  opacity: 0;
  transform: translateX(-10px);
  transition: opacity 0.22s ease, transform 0.22s ease;
  pointer-events: none;
}

.sidebar.expanded .nav-label {
  opacity: 1;
  transform: translateX(0);
}

.nav-content {
  display: flex;
  align-items: center;
  justify-content: space-between;
  width: 100%;
}

/* ── Cart Ambient Effect ── */
.nav-item.cart-ambient {
  box-shadow: 0 0 15px rgba(255, 61, 110, 0.4);
  animation: pulse-glow 2s infinite ease-in-out;
  color: #fff;
  z-index: 10;
}

/* Subtle border when collapsed to hint at the glow better */
.sidebar:not(.expanded) .nav-item.cart-ambient {
  border: 1px solid rgba(255, 61, 110, 0.6);
}

@keyframes pulse-glow {
  0% { box-shadow: 0 0 8px rgba(255, 61, 110, 0.3); }
  50% { box-shadow: 0 0 18px rgba(255, 61, 110, 0.6); }
  100% { box-shadow: 0 0 8px rgba(255, 61, 110, 0.3); }
}

.cart-badge {
  background: #ff3d6e;
  color: #fff;
  font-size: 11px;
  font-weight: 900;
  padding: 2px 8px;
  border-radius: 20px;
  opacity: 0;
  transform: scale(0.5);
  transition: opacity 0.22s ease, transform 0.22s ease;
  pointer-events: none;
}

.sidebar.expanded .cart-badge {
  opacity: 1;
  transform: scale(1);
}

/* Base shape of nav items when collapsed: limit width to make a circle */
.sidebar:not(.expanded) .nav-item.cart-ambient::after {
  content: '';
  position: absolute;
  top: 8px;
  right: 8px;
  width: 8px;
  height: 8px;
  background: #ff3d6e;
  border-radius: 50%;
  box-shadow: 0 0 8px #ff3d6e;
}

.fade-pop-enter-active,
.fade-pop-leave-active {
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.fade-pop-enter-from,
.fade-pop-leave-to {
  opacity: 0;
  transform: scale(0.5) translateY(10px);
}

/* ── Brand ── */
.sidebar-brand {
  margin-top: auto;
  width: calc(100% - 20px);
  margin-left: 10px;
  margin-right: 10px;
}

.brand-text {
  display: block;
  background: rgba(255, 255, 255, 0.1);
  border: 1px solid rgba(255, 255, 255, 0.22);
  border-radius: 20px;
  padding: 10px 0;
  font-size: 11px;
  font-weight: 800;
  color: rgba(255, 255, 255, 0.88);
  letter-spacing: 0.04em;
  text-align: center;
  white-space: nowrap;
  writing-mode: vertical-rl;
  text-orientation: mixed;
  transform: rotate(180deg);
  transition: transform 0.22s ease, padding 0.22s ease, font-size 0.22s ease;
}

.sidebar.expanded .brand-text {
  writing-mode: horizontal-tb;
  transform: rotate(0deg);
  padding: 10px 16px;
  font-size: 12px;
}
</style>