<script setup>
import { Head, Link, usePage, router } from '@inertiajs/vue3';
import Swal from 'sweetalert2'; // <--- Import SweetAlert2

defineProps({
    galleries: Object,
});

const formatDate = (dateString) => {
    if (!dateString) return '-';
    return new Date(dateString).toLocaleDateString('id-ID', {
        day: 'numeric', month: 'long', year: 'numeric'
    });
};

// Fungsi Hapus pakai SweetAlert2 yang Cantik ala Dark Mode
const deleteGallery = (id) => {
    Swal.fire({
        title: 'Yakin mau hapus foto ini, lek?',
        text: "File foto dan datanya bakal hilang permanen!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444', // Merah Tailwind
        cancelButtonColor: '#374151',  // Abu-abu gelap Tailwind
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        background: '#1f2937', // Background Dark Mode (Gray-800)
        color: '#f9fafb',      // Teks Putih
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(route('admin.galleries.destroy', id), {
                preserveScroll: true,
                onSuccess: () => {
                    Swal.fire({
                        title: 'Terhapus!',
                        text: 'Foto dokumentasi berhasil dibasmi.',
                        icon: 'success',
                        background: '#1f2937',
                        color: '#f9fafb',
                        timer: 1500,
                        showConfirmButton: false
                    });
                }
            });
        }
    });
};
</script>

<template>
    <Head title="Kelola Galeri - Admin Panel" />

    <div class="min-h-screen bg-gray-900 text-gray-100 p-8">
        <div class="mx-auto max-w-6xl">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1 class="text-2xl font-bold text-white">Kelola Dokumentasi (Galeri)</h1>
                    <Link :href="route('dashboard')" class="text-sm text-indigo-400 hover:text-indigo-300">
                        &larr; Kembali ke Dashboard
                    </Link>
                </div>
                <Link 
                    :href="route('admin.galleries.create')" 
                    class="bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 rounded-lg font-semibold transition"
                >
                    + Upload Foto
                </Link>
            </div>

           <!-- Flash Message / Alert -->
            <div v-if="$page.props.flash?.message" class="mb-6 bg-emerald-500/25 border border-emerald-500 text-emerald-300 px-4 py-3 rounded-lg shadow-lg flex items-center justify-between">
                <span class="font-medium text-sm">{{ $page.props.flash.message }}</span>
            </div>

            <!-- Grid Foto Galeri -->
            <div class="grid gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
                <div v-for="item in galleries.data" :key="item.id" class="bg-gray-800 rounded-xl border border-gray-700 overflow-hidden group flex flex-col justify-between">
                    <div>
                        <img :src="`/storage/${item.image_path}`" :alt="item.title" class="h-40 w-full object-cover group-hover:scale-105 transition duration-300" />
                        <div class="p-4">
                            <h3 class="font-bold text-white text-sm truncate">{{ item.title }}</h3>
                            <p class="text-xs text-gray-400 mt-1">{{ item.activity_name || 'Kegiatan Umum' }}</p>
                            <p class="text-[10px] text-gray-500 mt-2">Diunggah: {{ formatDate(item.created_at) }}</p>
                        </div>
                    </div>
                        
                    <!-- Tombol Aksi: Edit & Hapus -->
                    <div class="px-4 pb-4 pt-3 flex items-center justify-between border-t border-gray-700/60 bg-gray-800/50">
                        <Link 
                            :href="route('admin.galleries.edit', item.id)" 
                            class="text-indigo-400 hover:text-indigo-300 font-medium text-sm flex items-center gap-1"
                        >
                            ✏️ Edit
                        </Link>
                        
                        <button 
                            @click="deleteGallery(item.id)" 
                            type="button"
                            class="text-red-400 hover:text-red-300 font-medium text-sm flex items-center gap-1"
                        >
                            🗑️ Hapus
                        </button>
                    </div>
                </div>
            </div>

            <div v-if="!galleries.data.length" class="mt-10 bg-gray-800 rounded-xl border border-gray-700 p-12 text-center text-gray-500">
                Belum ada foto dokumentasi yang diupload.
            </div>
        </div>
    </div>
</template>