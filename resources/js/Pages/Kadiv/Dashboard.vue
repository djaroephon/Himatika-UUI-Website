<script setup>
import { computed } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

const props = defineProps({
    programs: {
        type: Array,
        default: () => [],
    },
    members: {
        type: Array,
        default: () => [],
    },
    cmsStats: {
        type: Object,
        default: null,
    },
});

const page = usePage();
const user = computed(() => page.props.auth.user);

const approvedCount = computed(() => props.programs.filter((p) => p.status === 'approved').length);
const pendingCount = computed(() => props.programs.filter((p) => p.status === 'pending').length);
</script>

<template>
    <Head title="Dashboard Kepala Divisi" />

    <DashboardLayout>
        <div class="space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-xl sm:text-2xl font-bold text-slate-900">
                        Dashboard Divisi {{ user?.division?.name || '' }}
                    </h1>
                    <p class="text-sm text-slate-500 mt-1">
                        Kelola pengajuan program kerja, progres pelaksanaan, dan anggota divisi Anda.
                    </p>
                </div>

                <Link
                    :href="route('kadiv.work-programs.index')"
                    class="px-4 py-2.5 rounded-lg text-xs sm:text-sm font-semibold bg-indigo-600 hover:bg-indigo-700 text-white shadow-sm transition text-center"
                >
                    + Kelola Program Kerja
                </Link>
            </div>

            <!-- Statistik Divisi -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Proker Divisi</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ programs.length }}</p>
                    <p class="text-xs text-slate-500 mt-1">{{ approvedCount }} disetujui • {{ pendingCount }} menunggu</p>
                </div>

                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Anggota Divisi</p>
                    <p class="text-3xl font-extrabold text-indigo-600 mt-1">{{ members.length }}</p>
                    <p class="text-xs text-slate-500 mt-1">Pengurus aktif di divisi ini</p>
                </div>

                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Proker Disetujui</p>
                    <p class="text-3xl font-extrabold text-emerald-600 mt-1">{{ approvedCount }}</p>
                    <p class="text-xs text-slate-500 mt-1">Siap / sedang berjalan</p>
                </div>
            </div>

            <!-- Panel Pintasan CMS Publik Khusus Kadiv Kominfo -->
            <div v-if="cmsStats" class="bg-indigo-950 text-white p-6 rounded-2xl shadow-sm space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded bg-indigo-500/30 text-indigo-200">
                            HAK AKSES KHUSUS KOMINFO
                        </span>
                        <h2 class="text-lg font-bold mt-1">Manajemen Konten Portal Publik (CMS)</h2>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <Link :href="route('kadiv.cms.posts.index')" class="p-4 rounded-xl bg-white/10 hover:bg-white/15 transition">
                        <p class="text-2xl font-extrabold">{{ cmsStats.posts }}</p>
                        <p class="text-xs text-indigo-200 mt-0.5">Berita & Artikel →</p>
                    </Link>
                    <Link :href="route('kadiv.cms.events.index')" class="p-4 rounded-xl bg-white/10 hover:bg-white/15 transition">
                        <p class="text-2xl font-extrabold">{{ cmsStats.events }}</p>
                        <p class="text-xs text-indigo-200 mt-0.5">Agenda Events →</p>
                    </Link>
                    <Link :href="route('kadiv.cms.galleries.index')" class="p-4 rounded-xl bg-white/10 hover:bg-white/15 transition">
                        <p class="text-2xl font-extrabold">{{ cmsStats.galleries }}</p>
                        <p class="text-xs text-indigo-200 mt-0.5">Foto Galeri →</p>
                    </Link>
                    <Link :href="route('kadiv.cms.suggestions.index')" class="p-4 rounded-xl bg-white/10 hover:bg-white/15 transition">
                        <p class="text-2xl font-extrabold text-amber-300">{{ cmsStats.unreplied_suggestions }}</p>
                        <p class="text-xs text-indigo-200 mt-0.5">Saran Belum Dibalas →</p>
                    </Link>
                </div>
            </div>

            <!-- Daftar Proker & Anggota Divisi -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                    <h2 class="text-base font-bold text-slate-900 mb-4">Daftar Program Kerja Divisi</h2>
                    <div class="space-y-3">
                        <div
                            v-for="p in programs"
                            :key="p.id"
                            class="p-4 rounded-xl border border-slate-200 space-y-2"
                        >
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="text-sm font-bold text-slate-900">{{ p.title }}</h3>
                                <span
                                    class="px-2.5 py-0.5 text-[11px] font-bold uppercase rounded-full"
                                    :class="{
                                        'bg-emerald-100 text-emerald-700': p.status === 'approved',
                                        'bg-amber-100 text-amber-700': p.status === 'pending',
                                        'bg-rose-100 text-rose-700': p.status === 'rejected',
                                        'bg-blue-100 text-blue-700': p.status === 'revision',
                                    }"
                                >
                                    {{ p.status }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-500">
                                Target Pelaksanaan: {{ $formatTanggal(p.target_date) }} • Progres: {{ p.progress || 0 }}%
                            </p>
                            <div class="w-full bg-slate-100 rounded-full h-2">
                                <div class="bg-indigo-600 h-2 rounded-full" :style="{ width: `${p.progress || 0}%` }"></div>
                            </div>
                        </div>

                        <p v-if="programs.length === 0" class="text-xs text-slate-400 text-center py-8 border border-dashed border-slate-200 rounded-xl">
                            Belum ada program kerja yang diajukan untuk divisi ini.
                        </p>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                    <h2 class="text-base font-bold text-slate-900 mb-4">Anggota Divisi</h2>
                    <div class="space-y-2.5">
                        <div
                            v-for="m in members"
                            :key="m.id"
                            class="p-3 rounded-lg bg-slate-50 border border-slate-100"
                        >
                            <p class="text-sm font-bold text-slate-900">{{ m.name }}</p>
                            <p class="text-xs text-slate-500">
                                {{ m.nim }} • <span class="uppercase font-semibold">{{ m.jabatan_detail || m.role }}</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </DashboardLayout>
</template>