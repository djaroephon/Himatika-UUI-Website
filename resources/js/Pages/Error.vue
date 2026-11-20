<script setup>
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    status: {
        type: Number,
        required: true,
    },
});

const errorDetail = computed(() => {
    return {
        403: {
            badge: 'AKSES DITOLAK',
            title: 'Anda Tidak Memiliki Izin',
            description: 'Halaman atau aksi ini dibatasi khusus untuk role pengurus tertentu di sistem HIMATIKA.',
        },
        404: {
            badge: 'HALAMAN TIDAK DITEMUKAN',
            title: 'Halaman yang Dicari Tidak Ada',
            description: 'Tautan mungkin sudah dipindahkan, dihapus, atau alamat URL yang Anda masukkan keliru.',
        },
        419: {
            badge: 'SESI BERAKHIR',
            title: 'Halaman Kadaluarsa',
            description: 'Token keamanan sesi Anda telah habis. Silakan muat ulang halaman dan coba lagi.',
        },
        429: {
            badge: 'TERLALU BANYAK PERMINTAAN',
            title: 'Batas Percobaan Tercapai',
            description: 'Sistem membatasi permintaan sementara demi keamanan. Tunggu 1 menit lalu coba kembali.',
        },
        500: {
            badge: 'GANGGUAN SERVER',
            title: 'Terjadi Kesalahan Internal',
            description: 'Server sedang mengalami kendala teknis. Silakan coba beberapa saat lagi atau hubungi tim IT HIMATIKA.',
        },
        503: {
            badge: 'MAINTENANCE',
            title: 'Sistem Sedang Pemeliharaan',
            description: 'Portal HIMATIKA sedang dalam proses pembaruan sistem. Silakan kembali sebentar lagi.',
        },
    }[props.status] || {
        badge: 'ERROR SISTEM',
        title: 'Terjadi Kesalahan',
        description: 'Permintaan tidak dapat diproses saat ini.',
    };
});

const goBack = () => {
    window.history.back();
};
</script>

<template>
    <Head :title="`${status} - ${errorDetail.title}`" />

    <div class="min-h-screen bg-slate-950 text-white flex flex-col items-center justify-center px-6 relative overflow-hidden">
        <div class="absolute -top-32 -left-32 w-96 h-96 bg-indigo-600/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-blue-600/20 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 max-w-lg w-full text-center bg-slate-900/80 border border-slate-800 backdrop-blur-xl rounded-2xl p-8 sm:p-10 shadow-2xl">
            <span class="inline-block px-3 py-1 text-xs font-bold tracking-wider uppercase rounded-full bg-indigo-500/15 text-indigo-400 border border-indigo-500/30 mb-4">
                {{ errorDetail.badge }}
            </span>

            <h1 class="text-6xl sm:text-7xl font-extrabold tracking-tight text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-cyan-400 mb-3">
                {{ status }}
            </h1>

            <h2 class="text-xl sm:text-2xl font-bold text-slate-100 mb-3">
                {{ errorDetail.title }}
            </h2>

            <p class="text-sm text-slate-400 leading-relaxed mb-8">
                {{ errorDetail.description }}
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                <button
                    @click="goBack"
                    class="w-full sm:w-auto px-5 py-2.5 rounded-xl text-sm font-semibold bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 transition"
                >
                    ← Kembali
                </button>

                <Link
                    href="/"
                    class="w-full sm:w-auto px-5 py-2.5 rounded-xl text-sm font-semibold bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-600/25 transition"
                >
                    Ke Beranda HIMATIKA
                </Link>
            </div>
        </div>

        <p class="mt-6 text-xs text-slate-500">
            HIMATIKA • Universitas Ubudiyah Indonesia
        </p>
    </div>
</template>