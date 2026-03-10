<template>
  <div class="admin-page" :class="{ 'sidebar-expanded': isSidebarExpanded }">
    <Sidebar @expanded="val => isSidebarExpanded = val" />

    <div class="admin-container">
      <div class="header-section">
        <h1 class="page-title">Kelola Produk</h1>
        <button class="btn-primary" @click="openModal()">
          <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
          Tambah Produk
        </button>
      </div>

      <div class="content-card">
        <div v-if="loading" class="loading-state">
          <p>Memuat data produk...</p>
        </div>

        <div v-else-if="products.length === 0" class="empty-state">
          <p>Belum ada produk. Silakan tambahkan produk baru.</p>
        </div>

        <table v-else class="data-table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Gambar</th>
              <th>Nama Produk</th>
              <th>Kategori</th>
              <th>Harga</th>
              <th>Stok</th>
              <th class="actions-col">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="product in products" :key="product.id">
              <td>#{{ product.id }}</td>
              <td>
                <div class="product-img">
                  <img v-if="product.image" :src="`/storage/${product.image}`" :alt="product.name" />
                  <div v-else class="img-placeholder">No Img</div>
                </div>
              </td>
              <td class="product-name">{{ product.name }}</td>
              <td>{{ product.category?.name || '-' }}</td>
              <td class="product-price">Rp {{ formatPrice(product.price) }}</td>
              <td>
                <span class="stock-badge" :class="{ 'low-stock': product.stock < 10 }">
                  {{ product.stock }}
                </span>
              </td>
              <td class="actions-col">
                <button class="btn-icon edit" @click="openModal(product)" title="Edit">
                  <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                </button>
                <button class="btn-icon delete" @click="confirmDelete(product)" title="Hapus">
                  <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                </button>
              </td>
            </tr>
          </tbody>
        </table>

        <!-- Pagination -->
        <div v-if="totalPages > 1" class="pagination">
          <button class="page-btn" :disabled="currentPage === 1" @click="changePage(currentPage - 1)">Periode Sebelumnya</button>
          <span class="page-info">Halaman {{ currentPage }} dari {{ totalPages }}</span>
          <button class="page-btn" :disabled="currentPage === totalPages" @click="changePage(currentPage + 1)">Selanjutnya</button>
        </div>
      </div>
    </div>

    <!-- Modal Form -->
    <div v-if="showModal" class="modal-overlay" @click.self="closeModal">
      <div class="modal-content">
        <h2 class="modal-title">{{ isEditing ? 'Edit Produk' : 'Tambah Produk Baru' }}</h2>
        
        <form @submit.prevent="submitForm">
          <div class="form-group">
            <label>Nama Produk</label>
            <input type="text" v-model="form.name" required placeholder="Masukkan nama produk" />
          </div>

          <div class="form-row">
            <div class="form-group">
              <label>Kategori</label>
              <select v-model="form.category_id" required>
                <option value="" disabled>Pilih Kategori</option>
                <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
              </select>
            </div>
            
            <div class="form-group">
              <label>Harga (Rp)</label>
              <input type="number" v-model="form.price" required min="0" placeholder="0" />
            </div>

            <div class="form-group">
              <label>Stok</label>
              <input type="number" v-model="form.stock" required min="0" placeholder="0" />
            </div>
          </div>

          <div class="form-group">
            <label>Deskripsi Singkat</label>
            <textarea v-model="form.description" rows="3" placeholder="Masukkan deskripsi produk"></textarea>
          </div>

          <div class="form-group">
            <label>Gambar Produk</label>
            <input type="file" @change="handleFileUpload" accept="image/*" />
            <p class="help-text" v-if="isEditing">Biarkan kosong jika tidak ingin mengubah gambar.</p>
          </div>

          <div class="modal-actions">
            <button type="button" class="btn-secondary" @click="closeModal">Batal</button>
            <button type="submit" class="btn-primary" :disabled="submitting">
              {{ submitting ? 'Menyimpan...' : 'Simpan Produk' }}
            </button>
          </div>
        </form>
      </div>
    </div>

  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import axios from 'axios'
import Sidebar from '../components/Sidebar.vue'

const isSidebarExpanded = ref<boolean>(false)

// State
const products = ref<any[]>([])
const categories = ref<any[]>([])
const loading = ref<boolean>(true)
const submitting = ref<boolean>(false)

// Pagination
const currentPage = ref<number>(1)
const totalPages = ref<number>(1)

// Modal State
const showModal = ref<boolean>(false)
const isEditing = ref<boolean>(false)
const editingId = ref<number | null>(null)

interface ProductForm {
  name: string
  description: string
  price: number | string
  stock: number | string
  category_id: number | string
  image: File | null
}

const form = ref<ProductForm>({
  name: '',
  description: '',
  price: '',
  stock: '',
  category_id: '',
  image: null
})

// Utilities
function formatPrice(val: string | number) {
  return Number(val).toLocaleString('id-ID')
}

// Fetch Data
async function fetchProducts(page = 1) {
  loading.value = true
  try {
    const res = await axios.get(`/api/products?page=${page}`)
    products.value = res.data.data
    currentPage.value = res.data.meta.current_page
    totalPages.value = res.data.meta.last_page
  } catch (error) {
    console.error('Failed to fetch products', error)
  } finally {
    loading.value = false
  }
}

async function fetchCategories() {
  try {
    // Assuming a CategoryController exists based on user requests for /kelola-kategori
    const res = await axios.get('/api/categories')
    // Handle both wrapped and unwrapped arrays
    categories.value = res.data.data || res.data || []
  } catch (error) {
    console.error('Failed to fetch categories', error)
  }
}

function changePage(page: number) {
  if (page >= 1 && page <= totalPages.value) {
    fetchProducts(page)
  }
}

// Modal Form Logic
function openModal(product: any = null) {
  if (product) {
    isEditing.value = true
    editingId.value = product.id
    form.value = {
      name: product.name,
      description: product.description || '',
      price: product.price,
      stock: product.stock,
      category_id: product.category_id || '',
      image: null // dont bind existing file
    }
  } else {
    isEditing.value = false
    editingId.value = null
    form.value = {
      name: '',
      description: '',
      price: '',
      stock: '',
      category_id: '',
      image: null
    }
  }
  showModal.value = true
}

function closeModal() {
  showModal.value = false
}

function handleFileUpload(event: Event) {
  const target = event.target as HTMLInputElement
  if (target.files && target.files.length > 0) {
    form.value.image = target.files[0]
  }
}

async function submitForm() {
  submitting.value = true
  try {
    const formData = new FormData()
    formData.append('name', form.value.name)
    formData.append('description', form.value.description)
    formData.append('price', String(form.value.price))
    formData.append('stock', String(form.value.stock))
    formData.append('category_id', String(form.value.category_id))
    
    if (form.value.image) {
      formData.append('image', form.value.image)
    }

    if (isEditing.value && editingId.value) {
      // For PUT requests with FormData in Laravel, use _method
      formData.append('_method', 'PUT')
      await axios.post(`/api/products/${editingId.value}`, formData, {
        headers: { 'Content-Type': 'multipart/form-data' }
      })
      alert('Produk berhasil diperbarui!')
    } else {
      await axios.post('/api/products', formData, {
        headers: { 'Content-Type': 'multipart/form-data' }
      })
      alert('Produk berhasil ditambahkan!')
    }
    closeModal()
    fetchProducts(currentPage.value)
  } catch (error: any) {
    console.error('Validation error', error.response?.data)
    alert('Terjadi kesalahan. Pastikan semua data terisi benar (terutama gambar jika produk baru).')
  } finally {
    submitting.value = false
  }
}

async function confirmDelete(product: any) {
  if (confirm(`Apakah Anda yakin ingin menghapus "${product.name}"?`)) {
    try {
      await axios.delete(`/api/products/${product.id}`)
      fetchProducts(currentPage.value)
    } catch (error) {
      console.error('Failed to delete product', error)
      alert('Gagal menghapus produk.')
    }
  }
}

onMounted(() => {
  fetchProducts()
  fetchCategories()
})
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Playfair+Display:wght@700;800;900&display=swap');

.admin-page {
  font-family: 'Nunito', sans-serif;
  background: #f4f7fa;
  min-height: 100vh;
  padding: 40px 32px 48px 96px;
  color: #1a2744;
  transition: padding-left 0.32s cubic-bezier(0.4, 0, 0.2, 1);
}

.admin-page.sidebar-expanded {
  padding-left: 252px;
}

.admin-container {
  max-width: 1100px;
  margin: 0 auto;
}

/* Header */
.header-section {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 32px;
}

.page-title {
  font-family: 'Playfair Display', serif;
  font-size: 32px;
  font-weight: 800;
  color: #1e3a8a;
  margin: 0;
}

.btn-primary {
  display: flex;
  align-items: center;
  gap: 8px;
  background: #2563c4;
  color: white;
  border: none;
  padding: 12px 24px;
  border-radius: 12px;
  font-weight: 700;
  font-size: 15px;
  cursor: pointer;
  transition: all 0.2s;
  box-shadow: 0 4px 12px rgba(37, 99, 196, 0.2);
}

.btn-primary:hover {
  background: #1e4fa3;
  transform: translateY(-2px);
  box-shadow: 0 6px 16px rgba(37, 99, 196, 0.3);
}

.btn-primary .icon {
  width: 20px;
  height: 20px;
}

/* Card & Table */
.content-card {
  background: #ffffff;
  border-radius: 20px;
  padding: 24px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
  overflow-x: auto;
}

.data-table {
  width: 100%;
  border-collapse: collapse;
  text-align: left;
}

.data-table th {
  padding: 16px;
  font-size: 13px;
  font-weight: 800;
  text-transform: uppercase;
  color: #64748b;
  border-bottom: 2px solid #e2e8f0;
  letter-spacing: 0.05em;
}

.data-table td {
  padding: 16px;
  vertical-align: middle;
  border-bottom: 1px solid #f1f5f9;
  font-size: 15px;
  font-weight: 600;
  color: #334155;
}

.product-img {
  width: 60px;
  height: 80px;
  border-radius: 8px;
  background: #f1f5f9;
  overflow: hidden;
  display: flex;
  align-items: center;
  justify-content: center;
}

.product-img img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.img-placeholder {
  font-size: 11px;
  color: #94a3b8;
  font-weight: 700;
}

.product-name {
  font-weight: 800;
  color: #0f172a;
  max-width: 250px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.product-price {
  color: #059669;
}

.stock-badge {
  display: inline-block;
  padding: 4px 10px;
  border-radius: 20px;
  font-size: 13px;
  font-weight: 800;
  background: #e0e7ff;
  color: #4f46e5;
}

.stock-badge.low-stock {
  background: #fee2e2;
  color: #ef4444;
}

.actions-col {
  text-align: right;
  width: 120px;
}

.btn-icon {
  background: none;
  border: none;
  border-radius: 8px;
  padding: 8px;
  cursor: pointer;
  color: #94a3b8;
  transition: all 0.2s;
  margin-left: 4px;
}

.btn-icon.edit:hover {
  color: #3b82f6;
  background: #eff6ff;
}

.btn-icon.delete:hover {
  color: #ef4444;
  background: #fef2f2;
}

.btn-icon svg {
  width: 20px;
  height: 20px;
}

.loading-state, .empty-state {
  text-align: center;
  padding: 48px 0;
  color: #64748b;
  font-weight: 600;
}

/* Pagination */
.pagination {
  display: flex;
  justify-content: flex-end;
  align-items: center;
  gap: 16px;
  margin-top: 24px;
  padding-top: 24px;
  border-top: 1px solid #f1f5f9;
}

.page-btn {
  background: white;
  border: 1px solid #cbd5e1;
  padding: 8px 16px;
  border-radius: 8px;
  font-weight: 700;
  font-family: 'Nunito', sans-serif;
  color: #475569;
  cursor: pointer;
  transition: all 0.2s;
}

.page-btn:not(:disabled):hover {
  border-color: #2563c4;
  color: #2563c4;
}

.page-btn:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.page-info {
  font-size: 14px;
  font-weight: 700;
  color: #64748b;
}

/* Modal */
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(15, 23, 42, 0.6);
  backdrop-filter: blur(4px);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
  padding: 24px;
  animation: fadeIn 0.2s ease-out;
}

@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

.modal-content {
  background: white;
  width: 100%;
  max-width: 600px;
  border-radius: 24px;
  padding: 32px;
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
  transform: translateY(0);
  animation: slideUp 0.3s cubic-bezier(0.16, 1, 0.3, 1);
  max-height: 90vh;
  overflow-y: auto;
}

@keyframes slideUp {
  from { transform: translateY(20px); opacity: 0; }
  to { transform: translateY(0); opacity: 1; }
}

.modal-title {
  font-family: 'Playfair Display', serif;
  font-size: 24px;
  font-weight: 800;
  color: #0f172a;
  margin: 0 0 24px;
}

.form-group {
  margin-bottom: 20px;
}

.form-row {
  display: grid;
  grid-template-columns: 2fr 1.5fr 1fr;
  gap: 16px;
}

.form-group label {
  display: block;
  font-size: 14px;
  font-weight: 800;
  color: #475569;
  margin-bottom: 8px;
}

.form-group input,
.form-group select,
.form-group textarea {
  width: 100%;
  padding: 12px 16px;
  border: 2px solid #e2e8f0;
  border-radius: 12px;
  font-family: 'Nunito', sans-serif;
  font-size: 15px;
  font-weight: 600;
  color: #0f172a;
  transition: all 0.2s;
  background: #f8fafc;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
  outline: none;
  border-color: #3b82f6;
  background: white;
  box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
}

.help-text {
  font-size: 13px;
  color: #64748b;
  margin-top: 6px;
}

.modal-actions {
  display: flex;
  justify-content: flex-end;
  gap: 12px;
  margin-top: 32px;
}

.btn-secondary {
  background: #f1f5f9;
  color: #475569;
  border: none;
  padding: 12px 24px;
  border-radius: 12px;
  font-weight: 700;
  font-family: 'Nunito', sans-serif;
  font-size: 15px;
  cursor: pointer;
  transition: all 0.2s;
}

.btn-secondary:hover {
  background: #e2e8f0;
  color: #0f172a;
}
</style>
