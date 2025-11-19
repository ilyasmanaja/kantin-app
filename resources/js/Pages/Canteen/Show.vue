<script setup>
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

// 1. Terima Data
const props = defineProps({
    canteen: Object,
    groupedMenus: Object,
    auth: Object 
});

const page = usePage(); 

// 2. Logika Keranjang & Catatan
const cart = ref({});
const cartNotes = ref({});

// State untuk Modal Checkout
const showCheckoutModal = ref(false); // Mengatur muncul/hilang popup
const guestNameInput = ref(''); // Menyimpan input nama tamu sementara

const addToCart = (menuId) => {
    if (!cart.value[menuId]) {
        cart.value[menuId] = 0;
        cartNotes.value[menuId] = ''; 
    }
    cart.value[menuId]++;
};

const removeFromCart = (menuId) => {
    if (cart.value[menuId] > 0) {
        cart.value[menuId]--;
        if (cart.value[menuId] === 0) {
            delete cart.value[menuId];
            delete cartNotes.value[menuId]; 
        }
    }
};

// 3. Hitung Total
const cartSummary = computed(() => {
    let totalQty = 0;
    let totalPrice = 0;
    let items = [];

    for (const category in props.groupedMenus) {
        for (const menu of props.groupedMenus[category]) {
            if (cart.value[menu.id] > 0) {
                const qty = cart.value[menu.id];
                totalQty += qty;
                totalPrice += menu.price * qty;
                
                items.push({ 
                    menu_id: menu.id,
                    name: menu.name, // Kita butuh nama menu buat ditampilkan di popup
                    quantity: qty, 
                    price: menu.price,
                    note: cartNotes.value[menu.id] || '' 
                });
            }
        }
    }
    return { totalQty, totalPrice, items };
});

// 4. Buka Modal Checkout
const openCheckout = () => {
    // Jika user login, otomatis isi namanya
    if (page.props.auth.user) {
        guestNameInput.value = page.props.auth.user.name;
    }
    // Buka Modal
    showCheckoutModal.value = true;
};

// 5. Proses Pesanan (Final)
const confirmOrder = () => {
    // Validasi Nama Tamu
    if (!page.props.auth.user && !guestNameInput.value.trim()) {
        alert("Nama pemesan wajib diisi ya!");
        return;
    }

    // Kirim Data
    useForm({
        canteen_id: props.canteen.id,
        items: cartSummary.value.items,
        total_price: cartSummary.value.totalPrice,
        guest_name: guestNameInput.value
    }).post(route('order.store'), {
        onFinish: () => {
            showCheckoutModal.value = false; // Tutup modal setelah selesai
        }
    });
};
</script>

<template>
    <Head :title="canteen.name" />

    <div class="min-h-screen bg-white pb-32 relative">
        
        <div class="relative h-48 bg-gray-200">
            <img v-if="canteen.image" :src="'/storage/' + canteen.image" class="w-full h-full object-cover" />
            <div v-else class="w-full h-full flex items-center justify-center text-gray-400">No Image</div>
            
            <Link :href="route('home')" class="absolute top-4 left-4 bg-white/80 p-2 rounded-full shadow backdrop-blur-sm hover:bg-white z-10">
                <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </Link>
        </div>

        <div class="px-6 py-4 -mt-6 bg-white rounded-t-3xl relative z-0 border-b shadow-sm">
            <h1 class="text-2xl font-bold text-gray-900">{{ canteen.name }}</h1>
            <p class="text-gray-500 text-sm mt-1 line-clamp-2">{{ canteen.description || 'Selamat menikmati menu kami.' }}</p>
        </div>

        <div class="p-6 space-y-8">
            <div v-for="(menus, categoryName) in groupedMenus" :key="categoryName">
                <h3 class="font-bold text-lg text-gray-800 mb-4 border-l-4 border-yellow-400 pl-3 sticky top-0 bg-white py-2 z-10">
                    {{ categoryName }}
                </h3>

                <div class="space-y-6">
                    <div v-for="menu in menus" :key="menu.id" class="flex items-start gap-4 pb-4 border-b last:border-0 border-gray-100">
                        <div class="w-24 h-24 bg-gray-100 rounded-xl flex-shrink-0 overflow-hidden">
                            <img v-if="menu.image" :src="'/storage/' + menu.image" class="w-full h-full object-cover" />
                            <div v-else class="w-full h-full flex flex-col items-center justify-center text-gray-300 text-xs">No IMG</div>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="font-bold text-gray-800 text-base truncate">{{ menu.name }}</h4>
                            <p class="text-gray-900 font-bold mt-1">Rp {{ Number(menu.price).toLocaleString('id-ID') }}</p>
                            <div class="mt-3 flex items-center justify-end">
                                <div v-if="cart[menu.id]" class="flex items-center bg-yellow-50 rounded-full border border-yellow-200 shadow-sm">
                                    <button @click="removeFromCart(menu.id)" class="w-8 h-8 flex items-center justify-center text-yellow-700 font-bold active:scale-90 transition">-</button>
                                    <span class="w-6 text-center text-sm font-bold text-gray-800">{{ cart[menu.id] }}</span>
                                    <button @click="addToCart(menu.id)" class="w-8 h-8 flex items-center justify-center text-yellow-700 font-bold active:scale-90 transition">+</button>
                                </div>
                                <button v-else @click="addToCart(menu.id)" class="bg-gray-100 text-gray-600 w-8 h-8 rounded-full flex items-center justify-center shadow-sm hover:bg-green-500 hover:text-white transition-colors active:scale-90">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                </button>
                            </div>
                            <div v-if="cart[menu.id]" class="mt-2 animate-fade-in">
                                <input type="text" v-model="cartNotes[menu.id]" placeholder="Catatan..." class="w-full text-xs border-gray-200 bg-gray-50 rounded-lg focus:ring-yellow-400 focus:border-yellow-400 py-1 px-2">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="cartSummary.totalQty > 0" class="fixed bottom-4 left-4 right-4 bg-gray-900 text-white p-4 rounded-2xl shadow-2xl flex justify-between items-center z-40 animate-bounce-in">
            <div class="flex flex-col">
                <span class="text-xs text-gray-400">{{ cartSummary.totalQty }} Item</span>
                <span class="font-bold text-lg">Rp {{ cartSummary.totalPrice.toLocaleString('id-ID') }}</span>
            </div>
            <button @click="openCheckout" class="bg-green-500 hover:bg-green-600 active:bg-green-700 text-white px-6 py-2 rounded-xl font-bold text-sm transition-colors shadow-lg">
                Lanjut &rarr;
            </button>
        </div>

        <div v-if="showCheckoutModal" class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-4 bg-black/60 backdrop-blur-sm transition-opacity animate-fade-in">
            <div class="bg-white w-full max-w-md rounded-t-3xl sm:rounded-2xl p-6 shadow-2xl transform transition-transform animate-slide-up">
                
                <div class="flex justify-between items-center mb-4 border-b pb-3">
                    <h3 class="text-lg font-bold text-gray-800">Konfirmasi Pesanan</h3>
                    <button @click="showCheckoutModal = false" class="text-gray-400 hover:text-gray-600 text-2xl font-bold">&times;</button>
                </div>

                <div class="max-h-60 overflow-y-auto space-y-3 mb-4 pr-2">
                    <div v-for="item in cartSummary.items" :key="item.menu_id" class="flex justify-between text-sm">
                        <div>
                            <span class="font-bold text-gray-700">{{ item.quantity }}x {{ item.name }}</span>
                            <p v-if="item.note" class="text-xs text-gray-500 italic">"{{ item.note }}"</p>
                        </div>
                        <span class="text-gray-600">Rp {{ (item.price * item.quantity).toLocaleString('id-ID') }}</span>
                    </div>
                </div>

                <div class="flex justify-between items-center border-t border-dashed pt-3 mb-6">
                    <span class="font-bold text-gray-600">Total Bayar</span>
                    <span class="font-black text-xl text-green-600">Rp {{ cartSummary.totalPrice.toLocaleString('id-ID') }}</span>
                </div>

                <div v-if="!page.props.auth.user" class="mb-6">
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Nama Pemesan</label>
                    <input 
                        type="text" 
                        v-model="guestNameInput" 
                        placeholder="Contoh: Han (Mahasiswa TI)" 
                        class="w-full border-gray-300 rounded-xl focus:ring-green-500 focus:border-green-500"
                        autofocus
                    />
                    <p class="text-xs text-gray-400 mt-1">*Nama ini akan dipanggil saat pesanan siap.</p>
                </div>
                <div v-else class="mb-6 bg-gray-50 p-3 rounded-xl flex items-center gap-3">
                    <div class="w-8 h-8 bg-green-100 text-green-600 rounded-full flex items-center justify-center font-bold">
                        {{ page.props.auth.user.name.charAt(0) }}
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Pesan sebagai:</p>
                        <p class="font-bold text-gray-800">{{ page.props.auth.user.name }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <button @click="showCheckoutModal = false" class="py-3 rounded-xl font-bold text-gray-600 bg-gray-100 hover:bg-gray-200 transition">
                        Batal
                    </button>
                    <button @click="confirmOrder" class="py-3 rounded-xl font-bold text-white bg-green-600 hover:bg-green-700 shadow-lg transition flex justify-center items-center gap-2">
                        <span>Pesan Sekarang</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </button>
                </div>

            </div>
        </div>

    </div>
</template>

<style>
.animate-bounce-in { animation: slideUpCart 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
.animate-slide-up { animation: slideUpModal 0.3s ease-out; }
.animate-fade-in { animation: fadeIn 0.2s ease-out; }

@keyframes slideUpCart {
    from { transform: translateY(120%); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}
@keyframes slideUpModal {
    from { transform: translateY(20px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}
</style>