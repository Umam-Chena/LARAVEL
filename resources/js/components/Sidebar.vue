<template>
  <div class="sidebar" :class="{ expanded: isExpanded }" @mouseenter="isExpanded = true" @mouseleave="isExpanded = false">

    <!-- Avatar User -->
    <div class="sidebar-avatar">
      <div class="avatar-circle">
        <span class="avatar-initials">{{ userInitials }}</span>
      </div>
    </div>

    <!-- Navigation Menu -->
    <nav class="sidebar-nav">
      <router-link
        v-for="item in menuItems"
        :key="item.name"
        :to="item.path"
        class="nav-item"
      >
        <span class="nav-label">{{ item.label }}</span>
      </router-link>
    </nav>

    <!-- Brand Name -->
    <div class="sidebar-brand">
      <span class="brand-text">Topik Book Store</span>
    </div>

  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'

const isExpanded = ref(false)

const userInitials = ref('T')

const menuItems = [
  { name: 'beranda',  label: 'Beranda',   path: '/'         },
  { name: 'wishlist', label: 'Wishlist',  path: '/wishlist'  },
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

.avatar-circle:hover {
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
  background: #d4f5f0;
  color: #1e4fa3;
  font-weight: 800;
}

/* Inverted radius trick */
.nav-item::before,
.nav-item::after {
  content: "";
  position: absolute;
  right: 0;
  width: 30px;
  height: 30px;
  background: transparent;
  pointer-events: none;
  opacity: 0;
  transition: opacity 0.2s;
}

.nav-item::before {
  top: -30px;
  border-bottom-right-radius: 30px;
  box-shadow: 15px 15px 0 15px #d4f5f0;
}

.nav-item::after {
  bottom: -30px;
  border-top-right-radius: 30px;
  box-shadow: 15px -15px 0 15px #d4f5f0;
}

.nav-item:hover::before,
.nav-item.router-link-exact-active::before,
.nav-item:hover::after,
.nav-item.router-link-exact-active::after {
  opacity: 1;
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