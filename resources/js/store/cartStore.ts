import { ref, watch } from 'vue'

export interface Product {
    id: number;
    name: string;
    description?: string;
    price: string | number;
    image: string | null;
    stock: number;
    category_id: number;
}

export interface CartItem extends Product {
    quantity: number;
}

// ── State ──
// Initialize from localStorage if available
const storedCart = localStorage.getItem('cartItems')
export const cartItems = ref<CartItem[]>(storedCart ? JSON.parse(storedCart) : [])

// ── Watcher ──
// Save to localStorage whenever cartItems changes
watch(cartItems, (newVal) => {
    localStorage.setItem('cartItems', JSON.stringify(newVal))
}, { deep: true })

// ── Actions ──
export function addToCart(product: Product) {
    const existingItem = cartItems.value.find(item => item.id === product.id)

    if (existingItem) {
        // Increment quantity if it doesnt exceed stock
        if (existingItem.quantity < product.stock) {
            existingItem.quantity += 1
            alert(`Berhasil menambahkan 1 lagi "${product.name}" ke keranjang!`)
        } else {
            alert(`Stok "${product.name}" tidak mencukupi.`)
        }
    } else {
        // Add new item to cart
        cartItems.value.push({ ...product, quantity: 1 })
        alert(`"${product.name}" berhasil ditambahkan ke keranjang!`)
    }
}

export function removeFromCart(productId: number) {
    cartItems.value = cartItems.value.filter(item => item.id !== productId)
}

export function updateQuantity(productId: number, quantity: number) {
    const item = cartItems.value.find(i => i.id === productId)
    if (item) {
        if (quantity > 0 && quantity <= item.stock) {
            item.quantity = quantity
        } else if (quantity > item.stock) {
            item.quantity = item.stock
            alert('Jumlah melebihi stok yang tersedia.')
        }
    }
}

export function clearCart() {
    cartItems.value = []
}
