<script setup>
import { Head, Link } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

defineProps({
    stats: {
        type: Object,
        default: () => ({
            total_pengurus: 0,
            pending_proker: 0,
            total_meetings: 0,
            total_alfa: 0,
            done_tasks: 0,
            total_tasks: 0,
        }),
    },
    topActiveUsers: {
        type: Array,
        default: () => [],
    },
});
</script>

<template>
    <Head title="Dashboard Wakahim" />

    <DashboardLayout>
        <div class="space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-xl sm:text-2xl font-bold text-slate-900">
                        Dashboard Wakil Ketua Himpunan
                    </h1>
                    <p class="text-sm text-slate-500 mt-1">
                        Monitoring internal keaktifan pengurus, kedisiplinan rapat, dan backup approval program kerja.
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <Link
                        :href="route('wakahim.approvals.index')"
                        class="px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 transition"
                    >
                        Approval Proker ({{ stats.pending_proker }})
                    </Link>
                    <Link
                        :href="route('wakahim.evaluations.index')"
                        class="px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold bg-indigo-600 hover:bg-indigo-700 text-white shadow-sm transition"
                    >
                        Rekap Evaluasi Pengurus
                    </Link>
                </div>
            </div>

            <!-- Statistik -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Pengurus</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ stats.total_pengurus }}</p>
                    <p class="text-xs text-slate-500 mt-1">Pengurus aktif periode ini</p>
                </div>

                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Rapat Terlaksana</p>
                    <p class="text-3xl font-extrabold text-indigo-600 mt-1">{{ stats.total_meetings }}</p>
                    <p class="text-xs text-slate-500 mt-1">Total catatan alfa: {{ stats.total_alfa }}</p>
                </div>

                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Penyelesaian Tugas</p>
                    <p class="text-3xl font-extrabold text-emerald-600 mt-1">{{ stats.done_tasks }} / {{ stats.total_tasks }}</p>
                    <p class="text-xs text-slate-500 mt-1">Tugas proker divisi selesai</p>
                </div>

                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Antrean Approval</p>
                    <p class="text-3xl font-extrabold text-amber-600 mt-1">{{ stats.pending_proker }}</p>
                    <p class="text-xs text-slate-500 mt-1">Proker menunggu peninjauan</p>
                </div>
            </div>

            <!-- Tabel Keaktifan Rapat Pengurus -->
            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-bold text-slate-900">Ringkasan Kehadiran Rapat Pengurus</h2>
                    <Link :href="route('wakahim.evaluations.index')" class="text-xs font-semibold text-indigo-600 hover:underline">
                        Lihat Evaluasi Lengkap →
                    </Link>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200 text-[11px] font-bold uppercase text-slate-400">
                                <th class="py-2.5 pr-3">Nama Pengurus</th>
                                <th class="py-2.5 px-3">Divisi / Role</th>
                                <th class="py-2.5 px-3 text-center">Hadir Rapat</th>
                                <th class="py-2.5 pl-3 text-center">Alfa</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            <tr v-for="u in topActiveUsers" :key="u.id">
                                <td class="py-3 pr-3">
                                    <p class="font-bold text-slate-900">{{ u.name }}</p>
                                    <p class="text-xs text-slate-400">{{ u.nim }}</p>
                                </td>
                                <td class="py-3 px-3">
                                    <span class="text-xs font-semibold text-slate-700">{{ u.division?.name || '-' }}</span>
                                    <span class="ml-2 px-2 py-0.5 text-[10px] font-bold uppercase rounded bg-slate-100 text-slate-600">{{ u.role }}</span>
                                </td>
                                <td class="py-3 px-3 text-center">
                                    <span class="px-2.5 py-0.5 text-xs font-bold rounded-full bg-emerald-100 text-emerald-700">
                                        {{ u.hadir_count }}x
                                    </span>
                                </td>
                                <td class="py-3 pl-3 text-center">
                                    <span
                                        class="px-2.5 py-0.5 text-xs font-bold rounded-full"
                                        :class="u.alfa_count > 0 ? 'bg-rose-100 text-rose-700' : 'bg-slate-100 text-slate-500'"
                                    >
                                        {{ u.alfa_count }}x
                                    </span>
                                </td>
                            </tr>
                            <tr v-if="topActiveUsers.length === 0">
                                <td colspan="4" class="py-6 text-center text-xs text-slate-400">
                                    Belum ada data kehadiran pengurus.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </DashboardLayout>
</template>