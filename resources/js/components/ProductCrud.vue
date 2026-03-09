<script setup lang="ts">
import axios from 'axios';
import { ref, onMounted } from 'vue';

interface Product {
    id: number | null;
    name: string;
    description: string;
    price: string | number;
    stock: string | number;
    image?: string | null;
}

const products = ref<Product[]>([]);
const imageFile = ref<File | null>(null);

const form = ref<Product>({
    id: null,
    name: '',
    description: '',
    price: '',
    stock: '',
});

const getProducts = async () => {
    const res = await axios.get('/api/products');
    console.log(res.data);
    products.value = res.data.data;
};

const handleImage = (e: Event) => {
    const input = e.target as HTMLInputElement;
    imageFile.value = input.files?.[0] ?? null;
};

const submitForm = async () => {
    const formData = new FormData();
    formData.append('name', form.value.name);
    formData.append('description', form.value.description);
    formData.append('price', String(form.value.price));
    formData.append('stock', String(form.value.stock));

    if (imageFile.value) {
        formData.append('image', imageFile.value);
    }

    if (form.value.id) {
        formData.append('_method', 'PUT');
        await axios.post(`/api/products/${form.value.id}`, formData);
    } else {
        await axios.post('/api/products', formData);
    }

    resetForm();
    getProducts();
};

const editProduct = (product: Product) => {
    form.value = { ...product };
};

const deleteProduct = async (id: number) => {
    if (confirm('Yakin mau hapus?')) {
        await axios.delete(`/api/products/${id}`);
        getProducts();
    }
};

const resetForm = () => {
    form.value = {
        id: null,
        name: '',
        description: '',
        price: '',
        stock: '',
    } as Product;
    imageFile.value = null;
};

onMounted(getProducts);
</script>

<template>
    <div class="min-h-screen bg-gray-100 p-10">
        <div class="mx-auto max-w-6xl">
            <h1 class="mb-8 text-3xl font-bold text-gray-800">Product CRUD</h1>

            <!-- FORM -->
            <div class="mb-8 rounded-xl bg-white p-6 shadow">
                <h2 class="mb-4 text-lg font-semibold">
                    {{ form.id ? 'Edit Product' : 'Tambah Product' }}
                </h2>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <input
                        v-model="form.name"
                        placeholder="Nama Product"
                        class="w-full rounded-lg border px-4 py-2 outline-none focus:ring-2 focus:ring-blue-400"
                    />

                    <input
                        v-model="form.price"
                        type="number"
                        placeholder="Harga"
                        class="w-full rounded-lg border px-4 py-2 outline-none focus:ring-2 focus:ring-blue-400"
                    />

                    <input
                        v-model="form.stock"
                        type="number"
                        placeholder="Stock"
                        class="w-full rounded-lg border px-4 py-2 outline-none focus:ring-2 focus:ring-blue-400"
                    />

                    <input
                        v-model="form.description"
                        placeholder="Deskripsi"
                        class="w-full rounded-lg border px-4 py-2 outline-none focus:ring-2 focus:ring-blue-400"
                    />

                    <input type="file" @change="handleImage" class="w-full rounded-lg border px-4 py-2" />
                </div>

                <div class="mt-4 flex gap-2">
                    <button @click="submitForm" class="rounded-lg bg-blue-500 px-4 py-2 text-white hover:bg-blue-600">
                        {{ form.id ? 'Update' : 'Simpan' }}
                    </button>

                    <button v-if="form.id" @click="resetForm" class="rounded-lg bg-gray-400 px-4 py-2 text-white hover:bg-gray-500">Batal</button>
                </div>
            </div>

            <!-- TABLE -->
            <div class="rounded-xl bg-white p-6 shadow">
                <table class="w-full border-collapse text-left">
                    <thead>
                        <tr class="border-b">
                            <th class="p-3">ID</th>
                            <th class="p-3">Image</th>
                            <th class="p-3">Nama</th>
                            <th class="p-3">Harga</th>
                            <th class="p-3">Stock</th>
                            <th class="p-3 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr v-for="product in products" :key="product.id ?? 0" class="border-b hover:bg-gray-50">
                            <td class="p-3">{{ product.id }}</td>

                            <td class="p-3">
                                <img v-if="product.image" :src="product.image" class="h-16 w-16 rounded object-cover" />
                            </td>

                            <td class="p-3">{{ product.name }}</td>
                            <td class="p-3">Rp {{ product.price }}</td>
                            <td class="p-3">{{ product.stock }}</td>

                            <td class="space-x-2 p-3 text-center">
                                <button @click="editProduct(product)" class="rounded bg-yellow-400 px-3 py-1 text-white hover:bg-yellow-500">
                                    Edit
                                </button>

                                <button @click="deleteProduct(product.id!)" class="rounded bg-red-500 px-3 py-1 text-white hover:bg-red-600">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
