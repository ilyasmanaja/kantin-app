<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { onMounted, onUnmounted } from 'vue';

const props = defineProps({
    order: Object
});

// --- AUTO REFRESH LOGIC (POLLING) ---
// Mengecek status ke server setiap 3 detik
let pollingInterval;

onMounted(() => {
    // Hanya jalankan polling kalau status belum 'completed' atau 'cancelled'
    if (props.order.status !== 'completed' && props.order.status !== 'cancelled') {
        pollingInterval = setInterval(() => {
            router.reload({ only: ['order'] }); // Cuma refresh data order
        }, 3000); // 3 Detik
    }
});

onUnmounted(() => {
    clearInterval(pollingInterval);
});

// Helper Status Color
const getStatusColor = (status) => {
    switch(status) {
        case 'pending': return 'bg-yellow-100 text-yellow-800 border-yellow-200';
        case 'cooking': return 'bg-blue-100 text-blue-800 border-blue-200';
        case 'ready': return 'bg-purple-100 text-purple-800 border-purple-200 animate-pulse';
        case 'completed': return 'bg-green-100 text-green-800 border-green-200';
        case 'cancelled': return 'bg-red-100 text-red-800 border-red-200';
        default: return 'bg-gray-100';
    }
};

const getStatusText = (status) => {
    switch(status) {
        case 'pending': return 'Menunggu Konfirmasi Kantin...';
        case 'cooking': return 'Sedang Dimasak, Mohon Tunggu!';
        case 'ready': return 'MAKANAN SIAP! Silakan Ambil.';
        case 'completed': return 'Pesanan Selesai. Terima Kasih!';
        case 'cancelled': return 'Maaf, Pesanan Dibatalkan.';
        default: return status;
    }
};
</script>

<template>
    <Head title="Lacak Pesanan" />

    <div class="min-h-screen bg-gray-50 flex flex-col items-center pt-6 px-4 pb-20">
        
        <div class="w-full max-w-md bg-white rounded-2xl shadow-lg overflow-hidden mb-6">
            <div class="p-6 text-center border-b border-gray-100">
                <h2 class="text-gray-500 text-sm uppercase tracking-wide font-bold mb-2">Nomor Antrian</h2>
                <h1 class="text-4xl font-black text-gray-900">#{{ order.id }}</h1>
                <p class="text-gray-400 text-xs mt-1">{{ new Date(order.created_at).toLocaleString('id-ID') }}</p>
            </div>

            <div :class="['p-6 text-center border-b-4', getStatusColor(order.status)]">
                <p class="text-2xl font-bold">{{ order.status.toUpperCase() }}</p>
                <p class="text-sm font-medium mt-1 opacity-80">{{ getStatusText(order.status) }}</p>
            </div>

            <div v-if="order.status === 'cooking'" class="p-4 flex justify-center bg-blue-50">
                <div class="flex gap-2">
                    <span class="w-3 h-3 bg-blue-400 rounded-full animate-bounce"></span>
                    <span class="w-3 h-3 bg-blue-400 rounded-full animate-bounce delay-100"></span>
                    <span class="w-3 h-3 bg-blue-400 rounded-full animate-bounce delay-200"></span>
                </div>
            </div>
        </div>

        <div class="w-full max-w-md bg-white rounded-2xl shadow-sm p-6">
            <h3 class="font-bold text-gray-800 mb-4 border-b pb-2">Rincian Pesanan</h3>
            
            <div class="space-y-3">
                <div v-for="item in order.items" :key="item.id" class="flex justify-between text-sm">
                    <div class="flex gap-3">
                        <span class="font-bold text-gray-600">{{ item.quantity }}x</span>
                        <span class="text-gray-800">{{ item.menu ? item.menu.name : 'Item dihapus' }}</span>
                    </div>
                    <span class="text-gray-500">Rp {{ (item.price * item.quantity).toLocaleString('id-ID') }}</span>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-dashed flex justify-between items-center">
                <span class="font-bold text-gray-600">Total Bayar</span>
                <span class="font-black text-xl text-green-600">Rp {{ Number(order.total_price).toLocaleString('id-ID') }}</span>
            </div>
            
            <div class="mt-2 text-center">
                <span class="text-xs text-gray-400 bg-gray-100 px-2 py-1 rounded">Metode: {{ order.payment_status === 'paid' ? 'Lunas' : 'Bayar di Kasir (COD)' }}</span>
            </div>
        </div>

        <div class="mt-8">
            <Link :href="route('home')" class="text-gray-500 hover:text-gray-800 font-medium text-sm underline">
                &larr; Kembali ke Menu Utama
            </Link>
        </div>

    </div>
</template>