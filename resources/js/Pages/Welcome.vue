<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canteens: Array,
});
</script>

<template>
    <Head title="Kantin Kampus" />

    <div class="min-h-screen bg-yellow-50 font-sans">
        <div class="bg-yellow-400 p-6 rounded-b-3xl shadow-md sticky top-0 z-10">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-white">Lapar, Pesan disini aja?</h1>
                    <p class="text-yellow-100 text-sm">Mau makan apa hari ini?</p>
                </div>
            </div>
            
            <div class="mt-4 bg-white rounded-full px-4 py-2 flex items-center shadow-sm">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                <span class="ml-2 text-gray-400 text-sm">Cari kantin favorit...</span>
            </div>
        </div>

        <div class="p-6 pb-20">
            <h2 class="font-bold text-lg text-gray-800 mb-4">Daftar Kantin</h2>
            
            <div class="grid gap-4">
                <Link 
                    v-for="canteen in canteens" 
                    :key="canteen.id"
                    :href="route('canteen.show', canteen.id)"
                    class="bg-white p-4 rounded-2xl shadow-sm flex items-center gap-4 hover:shadow-md transition-shadow"
                >
                    <div class="w-20 h-20 bg-gray-200 rounded-xl flex-shrink-0 overflow-hidden">
                        <img v-if="canteen.image" :src="'/storage/' + canteen.image" class="w-full h-full object-cover" />
                        <div v-else class="w-full h-full flex items-center justify-center text-gray-400 text-xs">No IMG</div>
                    </div>

                    <div class="flex-1">
                        <h3 class="font-bold text-lg text-gray-800">{{ canteen.name }}</h3>
                        <p class="text-sm text-gray-500 line-clamp-2">{{ canteen.description || 'Kantin lezat dan bergizi.' }}</p>
                        <div class="mt-2 flex items-center gap-2">
                            <span class="text-xs bg-green-100 text-green-600 px-2 py-0.5 rounded-md font-bold">BUKA</span>
                        </div>
                    </div>

                    <div class="text-gray-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </div>
                </Link>
            </div>

            <div v-if="canteens.length === 0" class="text-center py-20 text-gray-400">
                <p>Belum ada kantin yang buka :(</p>
            </div>
        </div>
    </div>
</template>