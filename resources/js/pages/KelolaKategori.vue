<template>
  <div class="admin-page" :class="{ 'sidebar-expanded': isSidebarExpanded }">
    <Sidebar @expanded="val => isSidebarExpanded = val" />

    <div class="admin-container">
      <div class="header-section">
        <h1 class="page-title">Kelola Kategori</h1>
        <button class="btn-primary" @click="openModal()">
          <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
          Tambah Kategori
        </button>
      </div>

      <div class="content-card">
        <div v-if="loading" class="loading-state">
          <p>Memuat data kategori...</p>
        </div>

        <div v-else-if="categories.length === 0" class="empty-state">
          <p>Belum ada kategori. Silakan tambahkan kategori baru.</p>
        </div>

        <table v-else class="data-table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Nama Kategori</th>
              <th class="actions-col">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="category in categories" :key="category.id">
              <td>#{{ category.id }}</td>
              <td class="category-name">{{ category.name }}</td>
              <td class="actions-col">
                <button class="btn-icon edit" @click="openModal(category)" title="Edit">
                  <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                </button>
                <button class="btn-icon delete" @click="confirmDelete(category)" title="Hapus">
                  <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Modal Form -->
    <div v-if="showModal" class="modal-overlay" @click.self="closeModal">
      <div class="modal-content">
        <h2 class="modal-title">{{ isEditing ? 'Edit Kategori' : 'Tambah Kategori Baru' }}</h2>
        
        <form @submit.prevent="submitForm">
          <div class="form-group">
            <label>Nama Kategori</label>
            <input type="text" v-model="form.name" required placeholder="Masukkan nama kategori" />
          </div>

          <div class="modal-actions">
            <button type="button" class="btn-secondary" @click="closeModal">Batal</button>
            <button type="submit" class="btn-primary" :disabled="submitting">
              {{ submitting ? 'Menyimpan...' : 'Simpan Kategori' }}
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
const categories = ref<any[]>([])
const loading = ref<boolean>(true)
const submitting = ref<boolean>(false)

// Modal State
const showModal = ref<boolean>(false)
const isEditing = ref<boolean>(false)
const editingId = ref<number | null>(null)

interface CategoryForm {
  name: string
}

const form = ref<CategoryForm>({
  name: ''
})

// Fetch Data
async function fetchCategories() {
  loading.value = true
  try {
    const res = await axios.get('/api/categories')
    // Handle both wrapped and unwrapped arrays depending on the API response structure
    categories.value = res.data.data || res.data || []
  } catch (error) {
    console.error('Failed to fetch categories', error)
  } finally {
    loading.value = false
  }
}

// Modal Form Logic
function openModal(category: any = null) {
  if (category) {
    isEditing.value = true
    editingId.value = category.id
    form.value = {
      name: category.name
    }
  } else {
    isEditing.value = false
    editingId.value = null
    form.value = {
      name: ''
    }
  }
  showModal.value = true
}

function closeModal() {
  showModal.value = false
}

async function submitForm() {
  submitting.value = true
  try {
    const payload = {
      name: form.value.name
    }

    if (isEditing.value && editingId.value) {
      // For PUT requests we can just rely on axios.put for simple JSON payloads
      await axios.put(`/api/categories/${editingId.value}`, payload)
      alert('Kategori berhasil diperbarui!')
    } else {
      await axios.post('/api/categories', payload)
      alert('Kategori berhasil ditambahkan!')
    }
    closeModal()
    fetchCategories()
  } catch (error: any) {
    console.error('Validation error', error.response?.data)
    alert('Terjadi kesalahan. Pastikan nama kategori valid.')
  } finally {
    submitting.value = false
  }
}

async function confirmDelete(category: any) {
  if (confirm(`Apakah Anda yakin ingin menghapus kategori "${category.name}"? Ini juga akan menghapus Kategori dari produk terkait (menjadi Tanpa Kategori).`)) {
    try {
      await axios.delete(`/api/categories/${category.id}`)
      fetchCategories()
    } catch (error: any) {
      console.error('Failed to delete category', error)
      if (error.response?.status === 409 || error.response?.data?.message?.includes('Constraint')) {
          alert('Gagal menghapus kategori. Pastikan tidak ada produk yang masih menggunakan kategori ini atau database memiliki fungsi SET NULL saat hapus kasade.');
      } else {
          alert('Gagal menghapus kategori.');
      }
    }
  }
}

onMounted(() => {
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
  max-width: 900px;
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

.category-name {
  font-weight: 800;
  color: #0f172a;
  width: 100%;
}

.actions-col {
  text-align: right;
  width: 120px;
  white-space: nowrap;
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
  max-width: 500px;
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

.form-group label {
  display: block;
  font-size: 14px;
  font-weight: 800;
  color: #475569;
  margin-bottom: 8px;
}

.form-group input {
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

.form-group input:focus {
  outline: none;
  border-color: #3b82f6;
  background: white;
  box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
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
