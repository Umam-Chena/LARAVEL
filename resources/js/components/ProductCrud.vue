<script setup>
import { ref, onMounted } from "vue"
import axios from "axios"

const products = ref([])
const imageFile = ref(null)

const form = ref({
    id: null,
    name: "",
    description: "",
    price: "",
    stock: ""
})

const getProducts = async () => {
    const res = await axios.get("/api/products")
    console.log(res.data)
    products.value = res.data.data
}

const handleImage = (e) => {
    imageFile.value = e.target.files[0]
}

const submitForm = async () => {

    const formData = new FormData()
    formData.append("name", form.value.name)
    formData.append("description", form.value.description)
    formData.append("price", form.value.price)
    formData.append("stock", form.value.stock)

    if (imageFile.value) {
        formData.append("image", imageFile.value)
    }

    if (form.value.id) {
        formData.append("_method", "PUT")
        await axios.post(`/api/products/${form.value.id}`, formData)
    } else {
        await axios.post("/api/products", formData)
    }

    resetForm()
    getProducts()
}

const editProduct = (product) => {
    form.value = { ...product }
}

const deleteProduct = async (id) => {
    if (confirm("Yakin mau hapus?")) {
        await axios.delete(`/api/products/${id}`)
        getProducts()
    }
}

const resetForm = () => {
    form.value = {
        id: null,
        name: "",
        description: "",
        price: "",
        stock: ""
    }
    imageFile.value = null
}

onMounted(getProducts)
</script>

<template>
<div class="min-h-screen bg-gray-100 p-10">

    <div class="max-w-6xl mx-auto">

        <h1 class="text-3xl font-bold mb-8 text-gray-800">
            Product CRUD
        </h1>

        <!-- FORM -->
        <div class="bg-white p-6 rounded-xl shadow mb-8">
            <h2 class="text-lg font-semibold mb-4">
                {{ form.id ? "Edit Product" : "Tambah Product" }}
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <input v-model="form.name"
                    placeholder="Nama Product"
                    class="border rounded-lg px-4 py-2 w-full focus:ring-2 focus:ring-blue-400 outline-none" />

                <input v-model="form.price"
                    type="number"
                    placeholder="Harga"
                    class="border rounded-lg px-4 py-2 w-full focus:ring-2 focus:ring-blue-400 outline-none" />

                <input v-model="form.stock"
                    type="number"
                    placeholder="Stock"
                    class="border rounded-lg px-4 py-2 w-full focus:ring-2 focus:ring-blue-400 outline-none" />

                <input v-model="form.description"
                    placeholder="Deskripsi"
                    class="border rounded-lg px-4 py-2 w-full focus:ring-2 focus:ring-blue-400 outline-none" />

                <input type="file"
                    @change="handleImage"
                    class="border rounded-lg px-4 py-2 w-full" />
            </div>

            <div class="mt-4 flex gap-2">
                <button @click="submitForm"
                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg">
                    {{ form.id ? "Update" : "Simpan" }}
                </button>

                <button v-if="form.id"
                    @click="resetForm"
                    class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded-lg">
                    Batal
                </button>
            </div>
        </div>

        <!-- TABLE -->
        <div class="bg-white p-6 rounded-xl shadow">
            <table class="w-full text-left border-collapse">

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
                    <tr v-for="product in products"
                        :key="product.id"
                        class="border-b hover:bg-gray-50">

                        <td class="p-3">{{ product.id }}</td>

                        <td class="p-3">
                            <img v-if="product.image"
                                :src="product.image"
                                class="w-16 h-16 object-cover rounded" />
                        </td>

                        <td class="p-3">{{ product.name }}</td>
                        <td class="p-3">Rp {{ product.price }}</td>
                        <td class="p-3">{{ product.stock }}</td>

                        <td class="p-3 text-center space-x-2">
                            <button
                                @click="editProduct(product)"
                                class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded">
                                Edit
                            </button>

                            <button
                                @click="deleteProduct(product.id)"
                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">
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