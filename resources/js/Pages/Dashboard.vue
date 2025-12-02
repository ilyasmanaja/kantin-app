<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import InputLabel from '@/Components/InputLabel.vue';
import { ref, onMounted, onUnmounted } from 'vue';
import axios from 'axios'; // <--- WAJIB IMPORT AXIOS

const props = defineProps({
    canteen: Object,
    categories: Array,
    orders: Array, // Data awal dari controller dashboard
    stats: Object
});

const activeTab = ref('orders');

// Kita buat variabel reaktif lokal agar bisa di-update oleh Axios
const localOrders = ref(props.orders);
const localStats = ref(props.stats);

// --- MESIN AUTO-UPDATE (AXIOS) ---
let polling;
onMounted(() => {
    polling = setInterval(async () => {
        if (activeTab.value === 'orders') {
            try {
                // Tembak ke route API yang baru kita buat
                const response = await axios.get(route('api.dashboard.orders'));
                
                // Update data di layar tanpa refresh halaman
                localOrders.value = response.data.orders;
                localStats.value = response.data.stats;
                
                console.log("Data updated!", new Date().toLocaleTimeString()); // Cek console
            } catch (error) {
                console.error("Gagal update data:", error);
            }
        }
    }, 3000); // Cek setiap 3 detik
});

onUnmounted(() => clearInterval(polling));

// --- SISA LOGIKA LAINNYA ---
const showEditCanteen = ref(false);
const editCanteenForm = useForm({
    name: props.canteen ? props.canteen.name : '',
    description: props.canteen ? props.canteen.description : '',
    image: null,
});
const submitEditCanteen = () => {
    editCanteenForm.post(route('canteen.update'), { onSuccess: () => { showEditCanteen.value = false; editCanteenForm.reset('image'); } });
};

const form = useForm({ name: '', price: '', category_id: props.categories[0]?.id || '', image: null });
const showAddMenu = ref(false);
const handleImageUpload = (e) => form.image = e.target.files[0];
const submitMenu = () => form.post(route('menu.store'), { onSuccess: () => { form.reset(); showAddMenu.value = false; } });
const toggleMenu = (id) => useForm({}).post(route('menu.toggle', id), { preserveScroll: true });

// Edit Menu Modal
const showEditMenuModal = ref(false);
const editingMenuId = ref(null);
const editMenuForm = useForm({ name: '', price: '', image: null });

const openEditMenu = (menu) => {
    editingMenuId.value = menu.id;
    editMenuForm.name = menu.name;
    editMenuForm.price = menu.price;
    editMenuForm.image = null;
    showEditMenuModal.value = true;
};

const submitEditMenu = () => {
    router.post(route('menu.update', editingMenuId.value), {
        name: editMenuForm.name,
        price: editMenuForm.price,
        image: editMenuForm.image,
    }, {
        preserveScroll: true,
        onSuccess: () => {
            showEditMenuModal.value = false;
            editMenuForm.reset();
            editingMenuId.value = null;
        }
    });
};

const handleEditImageUpload = (e) => editMenuForm.image = e.target.files[0];
const deleteMenu = (id) => { if(confirm('Hapus menu?')) useForm({}).delete(route('menu.delete', id)); };

const updateStatus = (orderId, status) => {
    // Kita tetap pakai router visit untuk update status (karena mengubah data)
    // Tapi setelah update, Axios akan otomatis mengambil data terbaru dalam 3 detik
    router.post(route('order.updateStatus', orderId), { status }, { preserveScroll: true });
};

const formatDate = (dateString) => {
    const options = { hour: '2-digit', minute: '2-digit' };
    return new Date(dateString).toLocaleTimeString('id-ID', options);
};
</script>

<template>
    <Head title="Dashboard Admin" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full overflow-hidden border-2 border-white shadow-sm bg-gray-200">
                         <img v-if="canteen && canteen.image" :src="'/storage/' + canteen.image" class="w-full h-full object-cover" />
                         <div v-else class="w-full h-full flex items-center justify-center text-xs text-gray-500">Foto</div>
                    </div>
                    <div>
                        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                            {{ canteen ? canteen.name : 'Dashboard' }}
                        </h2>
                        <p class="text-xs text-gray-500 truncate max-w-xs">{{ canteen ? canteen.description : '' }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <button @click="showEditCanteen = true" class="text-sm text-gray-600 hover:text-gray-900 underline">Edit Profil</button>
                    <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-bold">BUKA</span>
                </div>
            </div>
        </template>

        <div class="py-6">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

                 <div v-if="localStats" class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center gap-4">
                        <div class="p-3 bg-green-100 text-green-600 rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                        <div><p class="text-gray-500 text-sm">Omset Hari Ini</p><h3 class="text-2xl font-bold text-gray-800">Rp {{ localStats.today_revenue.toLocaleString('id-ID') }}</h3></div>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center gap-4">
                        <div class="p-3 bg-blue-100 text-blue-600 rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" /></svg>
                        </div>
                        <div><p class="text-gray-500 text-sm">Pesanan Hari Ini</p><h3 class="text-2xl font-bold text-gray-800">{{ localStats.today_orders }} Transaksi</h3></div>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center gap-4">
                        <div class="p-3 bg-yellow-100 text-yellow-600 rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" /></svg>
                        </div>
                        <div><p class="text-gray-500 text-sm">Perlu Diproses</p><h3 class="text-2xl font-bold text-gray-800">{{ localStats.pending_orders }} Pesanan</h3></div>
                    </div>
                </div>

                <div class="flex space-x-4 border-b border-gray-200 mb-6">
                    <button @click="activeTab = 'orders'" :class="activeTab === 'orders' ? 'border-yellow-500 text-yellow-600' : 'border-transparent text-gray-500 hover:text-gray-700'" class="py-2 px-4 border-b-2 font-bold text-lg transition-colors">
                        Pesanan Masuk <span v-if="localOrders.length" class="bg-red-500 text-white text-xs px-2 rounded-full ml-1 animate-pulse">{{ localOrders.filter(o => o.status === 'pending').length }}</span>
                    </button>
                    <button @click="activeTab = 'menus'" :class="activeTab === 'menus' ? 'border-yellow-500 text-yellow-600' : 'border-transparent text-gray-500 hover:text-gray-700'" class="py-2 px-4 border-b-2 font-bold text-lg transition-colors">
                        Kelola Menu
                    </button>
                </div>

                <div v-if="activeTab === 'orders'" class="space-y-4">
                    <div v-if="localOrders.length === 0" class="text-center py-10 text-gray-400 bg-white rounded-lg border-2 border-dashed">
                        <p>Belum ada pesanan masuk.</p>
                    </div>

                    <div v-for="order in localOrders" :key="order.id" class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 transition-all duration-500">
                        <div class="flex justify-between items-start mb-4 pb-3 border-b border-dashed">
                            <div>
                                <h3 class="font-bold text-lg">#ORDER-{{ order.id }}</h3>
                                <p class="text-gray-500 text-sm">Pemesan: <span class="font-semibold text-black">{{ order.guest_name }}</span> • {{ formatDate(order.created_at) }}</p>
                            </div>
                            <div class="text-right">
                                <span :class="{ 'bg-yellow-100 text-yellow-700': order.status === 'pending', 'bg-blue-100 text-blue-700': order.status === 'cooking', 'bg-purple-100 text-purple-700': order.status === 'ready', 'bg-green-100 text-green-700': order.status === 'completed', 'bg-red-100 text-red-700': order.status === 'cancelled' }" class="px-3 py-1 rounded-full text-xs font-bold uppercase">{{ order.status }}</span>
                                <p class="font-bold text-lg mt-1">Rp {{ Number(order.total_price).toLocaleString('id-ID') }}</p>
                            </div>
                        </div>

                        <div class="space-y-2 mb-4">
                            <div v-for="item in order.items" :key="item.id" class="flex justify-between text-sm border-b border-gray-50 pb-2 last:border-0">
                                <div>
                                    <span class="font-bold text-gray-800">{{ item.quantity }}x</span> <span class="text-gray-700">{{ item.menu ? item.menu.name : 'Menu Terhapus' }}</span>
                                    <p v-if="item.note" class="text-xs text-red-500 italic ml-4">"{{ item.note }}"</p>
                                </div>
                                <span class="text-gray-500">Rp {{ (item.price * item.quantity).toLocaleString('id-ID') }}</span>
                            </div>
                        </div>

                        <div class="flex justify-end gap-2 pt-2 mt-2">
                            <template v-if="order.status === 'pending'">
                                <button @click="updateStatus(order.id, 'cancelled')" class="px-4 py-2 bg-red-50 text-red-600 rounded-lg font-bold text-sm hover:bg-red-100 border border-red-200">Tolak</button>
                                <button @click="updateStatus(order.id, 'cooking')" class="px-4 py-2 bg-yellow-400 text-white rounded-lg font-bold text-sm hover:bg-yellow-500 shadow">Terima & Masak</button>
                            </template>
                            <template v-if="order.status === 'cooking'">
                                <button @click="updateStatus(order.id, 'ready')" class="px-4 py-2 bg-purple-600 text-white rounded-lg font-bold text-sm hover:bg-purple-700 shadow">Makanan Siap Disajikan</button>
                            </template>
                            <template v-if="order.status === 'ready'">
                                <button @click="updateStatus(order.id, 'completed')" class="px-4 py-2 bg-green-600 text-white rounded-lg font-bold text-sm hover:bg-green-700 shadow">Terima Uang & Selesai</button>
                            </template>
                            <div v-if="order.status === 'completed'" class="text-green-600 font-bold text-sm flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg> Transaksi Selesai
                            </div>
                        </div>
                    </div>
                </div>

                <div v-if="activeTab === 'menus'">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                        <div class="flex justify-between items-center">
                            <h3 class="text-lg font-bold">Daftar Menu</h3>
                            <PrimaryButton @click="showAddMenu = !showAddMenu">{{ showAddMenu ? 'Tutup' : '+ Menu Baru' }}</PrimaryButton>
                        </div>
                        <div v-if="showAddMenu" class="mt-6 bg-gray-50 p-4 rounded border">
                            <form @submit.prevent="submitMenu" class="space-y-4" enctype="multipart/form-data">
                                <div><InputLabel value="Nama" /><TextInput v-model="form.name" class="w-full" required /></div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div><InputLabel value="Harga" /><TextInput v-model="form.price" type="number" class="w-full" required /></div>
                                    <div><InputLabel value="Kategori" /><select v-model="form.category_id" class="w-full border-gray-300 rounded-md shadow-sm"><option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option></select></div>
                                </div>
                                <div><InputLabel value="Foto" /><input type="file" @change="handleImageUpload" class="mt-1 block w-full text-sm" /></div>
                                <div class="text-right"><PrimaryButton :disabled="form.processing">Simpan</PrimaryButton></div>
                            </form>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div v-for="menu in canteen.menus" :key="menu.id" class="bg-white p-4 rounded-lg shadow flex justify-between items-center">
                            <div class="flex items-center gap-4">
                                <div class="w-16 h-16 bg-gray-200 rounded-md overflow-hidden">
                                    <img v-if="menu.image" :src="'/storage/' + menu.image" class="w-full h-full object-cover" />
                                </div>
                                <div><h4 class="font-bold">{{ menu.name }}</h4><p class="text-sm text-yellow-600">Rp {{ menu.price.toLocaleString() }}</p></div>
                            </div>
                            <div class="flex flex-col gap-2">
                                <button @click="toggleMenu(menu.id)" :class="menu.is_available ? 'bg-green-500' : 'bg-gray-400'" class="px-3 py-1 rounded-full text-white text-xs font-bold w-16">{{ menu.is_available ? 'ON' : 'OFF' }}</button>
                                <button @click="openEditMenu(menu)" class="text-blue-500 hover:text-blue-700 text-xs font-semibold">Edit</button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <div v-if="showEditCanteen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
            <div class="bg-white w-full max-w-md rounded-2xl p-6 shadow-2xl">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold">Edit Profil Kantin</h3>
                    <button @click="showEditCanteen = false" class="text-gray-400 hover:text-gray-600">&times;</button>
                </div>
                
                <form @submit.prevent="submitEditCanteen" class="space-y-4" enctype="multipart/form-data">
                    <div><InputLabel value="Nama Kantin" /><TextInput v-model="editCanteenForm.name" class="w-full" required /></div>
                    <div><InputLabel value="Deskripsi" /><textarea v-model="editCanteenForm.description" class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 h-24"></textarea></div>
                    <div><InputLabel value="Ganti Foto Profil" /><input type="file" @input="editCanteenForm.image = $event.target.files[0]" class="mt-1 block w-full text-sm" /></div>
                    <div class="flex justify-end gap-2 pt-4">
                        <button type="button" @click="showEditCanteen = false" class="px-4 py-2 bg-gray-100 rounded-lg font-bold text-gray-600">Batal</button>
                        <PrimaryButton :disabled="editCanteenForm.processing">Simpan Perubahan</PrimaryButton>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Edit Menu -->
        <div v-if="showEditMenuModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
            <div class="bg-white w-full max-w-md rounded-2xl p-6 shadow-2xl">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold">Edit Menu</h3>
                    <button @click="showEditMenuModal = false" class="text-gray-400 hover:text-gray-600">&times;</button>
                </div>
                
                <form @submit.prevent="submitEditMenu" class="space-y-4" enctype="multipart/form-data">
                    <div>
                        <InputLabel value="Nama Menu" />
                        <TextInput v-model="editMenuForm.name" class="w-full" required />
                    </div>
                    <div>
                        <InputLabel value="Harga" />
                        <TextInput v-model="editMenuForm.price" type="number" class="w-full" required />
                    </div>
                    <div>
                        <InputLabel value="Ganti Foto" />
                        <input type="file" @change="handleEditImageUpload" class="mt-1 block w-full text-sm" />
                    </div>
                    <div class="flex justify-between gap-2 pt-4">
                        <button 
                            type="button" 
                            @click="deleteMenu(editingMenuId)" 
                            class="px-4 py-2 bg-red-50 text-red-600 rounded-lg font-bold text-sm hover:bg-red-100 border border-red-200"
                        >
                            Hapus Menu
                        </button>
                        <div class="flex gap-2">
                            <button 
                                type="button" 
                                @click="showEditMenuModal = false" 
                                class="px-4 py-2 bg-gray-100 rounded-lg font-bold text-gray-600"
                            >
                                Batal
                            </button>
                            <PrimaryButton :disabled="editMenuForm.processing">Simpan</PrimaryButton>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </AuthenticatedLayout>
</template>