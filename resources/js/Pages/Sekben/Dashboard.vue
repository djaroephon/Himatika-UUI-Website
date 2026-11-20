<script setup>
import { Head, Link } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

defineProps({
    stats: {
        type: Object,
        default: () => ({
            total_meetings: 0,
            total_documents: 0,
            saldo_kas: 0,
            unpaid_dues: 0,
            paid_dues: 0,
        }),
    },
    recentMeetings: {
        type: Array,
        default: () => [],
    },
    recentFinances: {
        type: Array,
        default: () => [],
    },
});
</script>

<template>
    <Head title="Dashboard Sekben" />

    <DashboardLayout>
        <div class="space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-xl sm:text-2xl font-bold text-slate-900">
                        Panel Administrasi & Keuangan (Sekben)
                    </h1>
                    <p class="text-sm text-slate-500 mt-1">
                        Pusat kendali rapat, absensi pengurus, arsip surat, dan pembukuan kas HIMATIKA.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <Link
                        :href="route('sekben.meetings.index')"
                        class="px-3.5 py-2 rounded-lg text-xs font-semibold bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 transition"
                    >
                        + Jadwal Rapat
                    </Link>
                    <Link
                        :href="route('sekben.finances.index')"
                        class="px-3.5 py-2 rounded-lg text-xs font-semibold bg-indigo-600 hover:bg-indigo-700 text-white shadow-sm transition"
                    >
                        + Catat Kas
                    </Link>
                </div>
            </div>

            <!-- 4 Kartu Statistik -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-slate-900 text-white p-5 rounded-xl shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Saldo Kas Himpunan</p>
                    <p class="text-2xl font-extrabold text-indigo-400 mt-1">{{ $formatRupiah(stats.saldo_kas) }}</p>
                    <p class="text-xs text-slate-400 mt-1">Pemasukan dikurangi pengeluaran</p>
                </div>

                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Iuran Kas Belum Lunas</p>
                    <p class="text-3xl font-extrabold text-amber-600 mt-1">{{ stats.unpaid_dues }}</p>
                    <p class="text-xs text-slate-500 mt-1">{{ stats.paid_dues }} tagihan sudah lunas</p>
                </div>

                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Agenda Rapat</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ stats.total_meetings }}</p>
                    <p class="text-xs text-slate-500 mt-1">Tercatat dalam sistem</p>
                </div>

                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Arsip Surat & Berkas</p>
                    <p class="text-3xl font-extrabold text-emerald-600 mt-1">{{ stats.total_documents }}</p>
                    <p class="text-xs text-slate-500 mt-1">Dokumen tersimpan aman</p>
                </div>
            </div>

            <!-- Rapat Terbaru & Transaksi Kas Terbaru -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-base font-bold text-slate-900">Jadwal Rapat Terakhir</h2>
                        <Link :href="route('sekben.meetings.index')" class="text-xs font-semibold text-indigo-600 hover:underline">
                            Semua Rapat →
                        </Link>
                    </div>
                    <div class="space-y-3">
                        <div
                            v-for="m in recentMeetings"
                            :key="m.id"
                            class="p-3.5 rounded-xl border border-slate-100 bg-slate-50 flex items-center justify-between"
                        >
                            <div>
                                <p class="text-sm font-bold text-slate-900">{{ m.title }}</p>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    {{ $formatTanggal(m.meeting_date, true) }} • {{ m.location }}
                                </p>
                            </div>
                            <span class="text-xs font-bold text-indigo-600">
                                {{ m.attendances_count }} Hadir
                            </span>
                        </div>
                        <p v-if="recentMeetings.length === 0" class="text-xs text-slate-400 text-center py-6">
                            Belum ada data rapat.
                        </p>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-base font-bold text-slate-900">Transaksi Kas Terakhir</h2>
                        <Link :href="route('sekben.finances.index')" class="text-xs font-semibold text-indigo-600 hover:underline">
                            Buku Kas →
                        </Link>
                    </div>
                    <div class="space-y-3">
                        <div
                            v-for="f in recentFinances"
                            :key="f.id"
                            class="p-3.5 rounded-xl border border-slate-100 bg-slate-50 flex items-center justify-between gap-3"
                        >
                            <div>
                                <span
                                    class="text-[10px] font-bold uppercase px-2 py-0.5 rounded"
                                    :class="f.type === 'income' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700'"
                                >
                                    {{ f.type === 'income' ? 'MASUK' : 'KELUAR' }}
                                </span>
                                <p class="text-sm font-bold text-slate-900 mt-1">{{ f.description }}</p>
                                <p class="text-xs text-slate-400">{{ $formatTanggal(f.transaction_date) }}</p>
                            </div>
                            <p
                                class="text-sm font-extrabold whitespace-nowrap"
                                :class="f.type === 'income' ? 'text-emerald-600' : 'text-rose-600'"
                            >
                                {{ f.type === 'income' ? '+' : '-' }} {{ $formatRupiah(f.amount) }}
                            </p>
                        </div>
                        <p v-if="recentFinances.length === 0" class="text-xs text-slate-400 text-center py-6">
                            Belum ada catatan transaksi kas.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </DashboardLayout>
</template>