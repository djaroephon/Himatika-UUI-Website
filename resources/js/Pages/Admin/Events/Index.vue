<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import Swal from 'sweetalert2';

defineProps({
    events: Object,
});

const formatDate = (dateString) => {
    if (!dateString) return '-';
    return new Date(dateString).toLocaleDateString('id-ID', {
        day: 'numeric', month: 'long', year: 'numeric'
    });
};

const deleteEvent = (id) => {
    Swal.fire({
        title: 'Yakin mau hapus agenda ini, lek?',
        text: "Data event bakal hilang permanen!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#374151',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        background: '#1f2937',
        color: '#f9fafb',
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(route('admin.events.destroy', id), {
                preserveScroll: true,
                onSuccess: () => {
                    Swal.fire({
                        title: 'Terhapus!',
                        text: 'Agenda berhasil dibasmi.',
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
    <Head title="Kelola Agenda - Admin Panel" />

    <div class="min-h-screen bg-gray-900 text-gray-100 p-8">
        <div class="mx-auto max-w-6xl">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1 class="text-2xl font-bold text-white">Kelola Event & Agenda</h1>
                    <Link :href="route('dashboard')" class="text-sm text-indigo-400 hover:text-indigo-300">
                        &larr; Kembali ke Dashboard
                    </Link>
                </div>
                <Link :href="route('admin.events.create')" class="bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 rounded-lg font-semibold transition">
                    + Buat Agenda
                </Link>
            </div>

            <!-- Flash Message -->
            <div v-if="$page.props.flash?.message" class="mb-6 bg-emerald-500/25 border border-emerald-500 text-emerald-300 px-4 py-3 rounded-lg shadow-lg flex items-center justify-between">
                <span class="font-medium text-sm">{{ $page.props.flash.message }}</span>
            </div>

            <!-- List Agenda -->
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                <div v-for="item in events.data" :key="item.id" class="bg-gray-800 rounded-xl border border-gray-700 p-5 flex flex-col justify-between shadow-md">
                    <div>
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="font-bold text-white text-base">{{ item.title }}</h3>
                            <span class="text-xs px-2.5 py-1 rounded-full bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">{{ item.status || 'Agenda' }}</span>
                        </div>
                        <p class="text-xs text-gray-400 mt-1 line-clamp-2">{{ item.description || 'Tidak ada deskripsi.' }}</p>
                        <div class="mt-4 space-y-1 text-xs text-gray-400">
                            <p>📅 Tanggal: <span class="text-gray-200 font-medium">{{ formatDate(item.event_date) }}</span></p>
                            <p>📍 Lokasi: <span class="text-gray-200 font-medium">{{ item.location }}</span></p>
                        </div>
                    </div>

                    <div class="mt-6 pt-3 border-t border-gray-700/60 flex items-center justify-between">
                        <Link :href="route('admin.events.edit', item.id)" class="text-indigo-400 hover:text-indigo-300 font-medium text-sm">
                            ✏️ Edit
                        </Link>
                        <button @click="deleteEvent(item.id)" type="button" class="text-red-400 hover:text-red-300 font-medium text-sm">
                            🗑️ Hapus
                        </button>
                    </div>
                </div>
            </div>

            <div v-if="!events.data.length" class="mt-10 bg-gray-800 rounded-xl border border-gray-700 p-12 text-center text-gray-500">
                Belum ada agenda atau event mendatang yang dibuat.
            </div>
        </div>
    </div>
</template>