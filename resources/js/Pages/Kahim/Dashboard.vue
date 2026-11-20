<script setup>
import { Head, Link } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

defineProps({
    stats: {
        type: Object,
        default: () => ({
            total_pengurus: 0,
            pending_proker: 0,
            approved_proker: 0,
            avg_progress: 0,
            saldo_kas: 0,
        }),
    },
    recentPendingPrograms: {
        type: Array,
        default: () => [],
    },
    upcomingMeetings: {
        type: Array,
        default: () => [],
    },
    divisionsSummary: {
        type: Array,
        default: () => [],
    },
});
</script>

<template>
    <Head title="Dashboard Kahim" />

    <DashboardLayout>
        <div class="space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-xl sm:text-2xl font-bold text-slate-900">
                        Ringkasan Eksekutif Ketua Himpunan
                    </h1>
                    <p class="text-sm text-slate-500 mt-1">
                        Pantau pengajuan program kerja divisi, progres realisasi, dan kondisi kas organisasi.
                    </p>
                </div>

                <Link
                    :href="route('kahim.approvals.index')"
                    class="px-4 py-2.5 rounded-lg text-xs sm:text-sm font-semibold bg-indigo-600 hover:bg-indigo-700 text-white shadow-sm transition text-center"
                >
                    Tinjau Approval Proker ({{ stats.pending_proker }})
                </Link>
            </div>

            <!-- Kartu Statistik -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Menunggu ACC</p>
                    <p class="text-3xl font-extrabold text-amber-600 mt-1">{{ stats.pending_proker }}</p>
                    <p class="text-xs text-slate-500 mt-1">Proposal proker baru</p>
                </div>

                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Proker Disetujui</p>
                    <p class="text-3xl font-extrabold text-emerald-600 mt-1">{{ stats.approved_proker }}</p>
                    <p class="text-xs text-slate-500 mt-1">Rata-rata progres {{ stats.avg_progress }}%</p>
                </div>

                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Pengurus Aktif</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ stats.total_pengurus }}</p>
                    <p class="text-xs text-slate-500 mt-1">Seluruh divisi HIMATIKA</p>
                </div>

                <div class="bg-slate-900 text-white p-5 rounded-xl shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Saldo Kas Himpunan</p>
                    <p class="text-2xl font-extrabold text-indigo-400 mt-1">{{ $formatRupiah(stats.saldo_kas) }}</p>
                    <p class="text-xs text-slate-400 mt-1">Update real-time Sekben</p>
                </div>
            </div>

            <!-- Konten Dua Kolom -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-base font-bold text-slate-900">Antrean Persetujuan Program Kerja</h2>
                        <Link :href="route('kahim.approvals.index')" class="text-xs font-semibold text-indigo-600 hover:underline">
                            Kelola Semua →
                        </Link>
                    </div>

                    <div class="space-y-3">
                        <div
                            v-for="item in recentPendingPrograms"
                            :key="item.id"
                            class="p-4 rounded-xl border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3"
                        >
                            <div>
                                <span class="text-[11px] font-bold uppercase tracking-wider px-2 py-0.5 rounded bg-indigo-50 text-indigo-700">
                                    {{ item.division?.name || 'Divisi' }}
                                </span>
                                <h3 class="text-sm font-bold text-slate-900 mt-1">{{ item.title }}</h3>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    Target Pelaksanaan: {{ $formatTanggal(item.target_date) }}
                                </p>
                            </div>
                            <Link
                                :href="route('kahim.approvals.index')"
                                class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-900 text-white hover:bg-slate-800 text-center"
                            >
                                Tinjau
                            </Link>
                        </div>

                        <div v-if="recentPendingPrograms.length === 0" class="py-8 text-center text-xs text-slate-400 border border-dashed border-slate-200 rounded-xl">
                            Tidak ada program kerja yang menunggu persetujuan.
                        </div>
                    </div>
                </div>

                <!-- Proker per Divisi & Agenda Rapat -->
                <div class="space-y-6">
                    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                        <h2 class="text-base font-bold text-slate-900 mb-3">Realisasi Proker Divisi</h2>
                        <div class="space-y-2.5">
                            <div
                                v-for="div in divisionsSummary"
                                :key="div.id"
                                class="flex items-center justify-between p-3 rounded-lg bg-slate-50"
                            >
                                <span class="text-sm font-semibold text-slate-800">{{ div.name }}</span>
                                <span class="text-xs font-bold text-indigo-600">
                                    {{ div.approved_proker }} / {{ div.total_proker }} ACC
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                        <h2 class="text-base font-bold text-slate-900 mb-3">Agenda Rapat Terdekat</h2>
                        <div class="space-y-2.5">
                            <div
                                v-for="m in upcomingMeetings"
                                :key="m.id"
                                class="p-3 rounded-lg border border-slate-100 bg-slate-50"
                            >
                                <p class="text-sm font-bold text-slate-900">{{ m.title }}</p>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    {{ $formatTanggal(m.meeting_date, true) }} • {{ m.location }}
                                </p>
                            </div>
                            <p v-if="upcomingMeetings.length === 0" class="text-xs text-slate-400 text-center py-4">
                                Belum ada jadwal rapat mendatang.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </DashboardLayout>
</template>