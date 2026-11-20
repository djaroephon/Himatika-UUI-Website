<script setup>
import { computed } from 'vue';
import { Head, router, usePage } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

const props = defineProps({
    tasks: {
        type: Array,
        default: () => [],
    },
    workPrograms: {
        type: Array,
        default: () => [],
    },
    cashDues: {
        type: Array,
        default: () => [],
    },
    attendances: {
        type: Array,
        default: () => [],
    },
});

const page = usePage();
const user = computed(() => page.props.auth.user);

const unpaidCash = computed(() => props.cashDues.filter((c) => c.status === 'unpaid'));
const hadirCount = computed(() => props.attendances.filter((a) => a.status === 'hadir').length);

const updateTaskStatus = (taskId, newStatus) => {
    router.patch(
        route('anggota.tasks.update', taskId),
        { status: newStatus },
        { preserveScroll: true }
    );
};

const namaBulan = (month) => {
    const bulan = [
        '', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    ];
    return bulan[Number(month)] || month;
};
</script>

<template>
    <Head title="Dashboard Anggota" />

    <DashboardLayout>
        <div class="space-y-6">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900">
                    Halo, {{ user?.name }}
                </h1>
                <p class="text-sm text-slate-500 mt-1">
                    Divisi {{ user?.division?.name || '-' }} • Pantau tugas program kerja, status kas pribadi, dan kehadiran rapat Anda.
                </p>
            </div>

            <!-- 3 Kartu Ringkasan -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Tugas Saya</p>
                    <p class="text-3xl font-extrabold text-indigo-600 mt-1">{{ tasks.length }}</p>
                    <p class="text-xs text-slate-500 mt-1">Penugasan proker divisi</p>
                </div>

                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Tunggakan Kas</p>
                    <p class="text-3xl font-extrabold mt-1" :class="unpaidCash.length > 0 ? 'text-amber-600' : 'text-emerald-600'">
                        {{ unpaidCash.length }} Bulan
                    </p>
                    <p class="text-xs text-slate-500 mt-1">
                        {{ unpaidCash.length > 0 ? 'Segera konfirmasi ke Sekben' : 'Semua iuran kas lunas' }}
                    </p>
                </div>

                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Kehadiran Rapat</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ hadirCount }} / {{ attendances.length }}</p>
                    <p class="text-xs text-slate-500 mt-1">Total rapat diikuti</p>
                </div>
            </div>

            <!-- Tugas Saya & Program Kerja Divisi -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                    <h2 class="text-base font-bold text-slate-900 mb-4">Daftar Tugas Saya</h2>
                    <div class="space-y-3">
                        <div
                            v-for="t in tasks"
                            :key="t.id"
                            class="p-4 rounded-xl border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3"
                        >
                            <div>
                                <span class="text-[11px] font-bold uppercase text-indigo-600">
                                    {{ t.work_program?.title || 'Program Kerja' }}
                                </span>
                                <p class="text-sm font-bold text-slate-900 mt-0.5">{{ t.title }}</p>
                                <p v-if="t.description" class="text-xs text-slate-500 mt-0.5">{{ t.description }}</p>
                            </div>

                            <select
                                :value="t.status"
                                @change="updateTaskStatus(t.id, $event.target.value)"
                                class="rounded-lg border-slate-300 text-xs font-semibold focus:border-indigo-500 focus:ring-indigo-500"
                            >
                                <option value="todo">Belum Dikerjakan</option>
                                <option value="in_progress">Sedang Berjalan</option>
                                <option value="done">Selesai</option>
                            </select>
                        </div>

                        <p v-if="tasks.length === 0" class="text-xs text-slate-400 text-center py-6 border border-dashed border-slate-200 rounded-xl">
                            Belum ada tugas khusus yang diberikan kepada Anda.
                        </p>
                    </div>
                </div>

                <!-- Tagihan Iuran Kas & Riwayat Absensi -->
                <div class="space-y-6">
                    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                        <h2 class="text-base font-bold text-slate-900 mb-3">Status Iuran Kas Pribadi</h2>
                        <div class="space-y-2.5">
                            <div
                                v-for="c in cashDues"
                                :key="c.id"
                                class="p-3 rounded-lg bg-slate-50 border border-slate-100 flex items-center justify-between"
                            >
                                <div>
                                    <p class="text-sm font-bold text-slate-800">{{ namaBulan(c.month) }} {{ c.year }}</p>
                                    <p class="text-xs text-slate-500">{{ $formatRupiah(c.amount) }}</p>
                                </div>
                                <span
                                    class="px-2.5 py-0.5 text-xs font-bold rounded-full"
                                    :class="c.status === 'paid' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700'"
                                >
                                    {{ c.status === 'paid' ? 'Lunas' : 'Belum Lunas' }}
                                </span>
                            </div>
                            <p v-if="cashDues.length === 0" class="text-xs text-slate-400 text-center py-4">
                                Belum ada tagihan iuran kas.
                            </p>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                        <h2 class="text-base font-bold text-slate-900 mb-3">Riwayat Kehadiran Rapat</h2>
                        <div class="space-y-2.5">
                            <div
                                v-for="a in attendances"
                                :key="a.id"
                                class="p-3 rounded-lg bg-slate-50 border border-slate-100 flex items-center justify-between"
                            >
                                <div>
                                    <p class="text-sm font-bold text-slate-800">{{ a.meeting?.title || 'Rapat Himpunan' }}</p>
                                    <p class="text-xs text-slate-500">{{ $formatTanggal(a.meeting?.meeting_date, true) }}</p>
                                </div>
                                <span
                                    class="px-2.5 py-0.5 text-xs font-bold uppercase rounded-full"
                                    :class="{
                                        'bg-emerald-100 text-emerald-700': a.status === 'hadir',
                                        'bg-blue-100 text-blue-700': a.status === 'izin' || a.status === 'sakit',
                                        'bg-rose-100 text-rose-700': a.status === 'alfa',
                                    }"
                                >
                                    {{ a.status }}
                                </span>
                            </div>
                            <p v-if="attendances.length === 0" class="text-xs text-slate-400 text-center py-4">
                                Belum ada riwayat kehadiran rapat.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </DashboardLayout>
</template>