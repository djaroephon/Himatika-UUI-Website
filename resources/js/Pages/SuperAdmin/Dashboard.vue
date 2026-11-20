<script setup>
import { Head, Link } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

defineProps({
    stats: {
        type: Object,
        default: () => ({
            active_users: 0,
            inactive_users: 0,
            pending_password: 0,
            total_divisions: 0,
        }),
    },
    divisions: {
        type: Array,
        default: () => [],
    },
    recentUsers: {
        type: Array,
        default: () => [],
    },
});
</script>

<template>
    <Head title="Dashboard Super Admin" />

    <DashboardLayout>
        <div class="space-y-6">
            <!-- Header & Pintasan -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-xl sm:text-2xl font-bold text-slate-900">
                        Control Center Super Admin
                    </h1>
                    <p class="text-sm text-slate-500 mt-1">
                        Ringkasan struktur divisi, status akun pengurus, dan keamanan akses sistem HIMATIKA.
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <Link
                        :href="route('superadmin.divisions.index')"
                        class="px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 transition"
                    >
                        Kelola Divisi
                    </Link>
                    <Link
                        :href="route('superadmin.users.index')"
                        class="px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold bg-indigo-600 hover:bg-indigo-700 text-white shadow-sm transition"
                    >
                        + Kelola Akun Pengurus
                    </Link>
                </div>
            </div>

            <!-- 4 Kartu Statistik Utama -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Pengurus Aktif</p>
                    <p class="text-3xl font-extrabold text-indigo-600 mt-1">{{ stats.active_users }}</p>
                    <p class="text-xs text-slate-500 mt-1">Akun aktif terdaftar</p>
                </div>

                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Divisi</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ stats.total_divisions }}</p>
                    <p class="text-xs text-slate-500 mt-1">Unit struktur organisasi</p>
                </div>

                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Belum Ganti Sandi</p>
                    <p class="text-3xl font-extrabold text-amber-600 mt-1">{{ stats.pending_password }}</p>
                    <p class="text-xs text-slate-500 mt-1">Masih pakai sandi baku</p>
                </div>

                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Akun Nonaktif</p>
                    <p class="text-3xl font-extrabold text-rose-600 mt-1">{{ stats.inactive_users }}</p>
                    <p class="text-xs text-slate-500 mt-1">Alumni / demisioner</p>
                </div>
            </div>

            <!-- Sebaran Anggota per Divisi & Akun Terbaru -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Sebaran per Divisi -->
                <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                    <h2 class="text-base font-bold text-slate-900 mb-4">Sebaran Pengurus per Divisi</h2>
                    <div class="space-y-3">
                        <div
                            v-for="div in divisions"
                            :key="div.id"
                            class="flex items-center justify-between p-3 rounded-lg bg-slate-50 border border-slate-100"
                        >
                            <div>
                                <p class="text-sm font-bold text-slate-800">{{ div.name }}</p>
                                <p class="text-[11px] text-slate-400">/{{ div.slug }}</p>
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-indigo-100 text-indigo-700">
                                {{ div.active_members_count }} Orang
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Akun Pengurus Terbaru -->
                <div class="lg:col-span-2 bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-base font-bold text-slate-900">Akun Pengurus Terakhir Ditambahkan</h2>
                        <Link :href="route('superadmin.users.index')" class="text-xs font-semibold text-indigo-600 hover:underline">
                            Lihat Semua →
                        </Link>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-slate-200 text-[11px] font-bold uppercase text-slate-400">
                                    <th class="py-2.5 pr-3">Nama & NIM</th>
                                    <th class="py-2.5 px-3">Role / Divisi</th>
                                    <th class="py-2.5 px-3">Status</th>
                                    <th class="py-2.5 pl-3 text-right">Terdaftar</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm">
                                <tr v-for="u in recentUsers" :key="u.id">
                                    <td class="py-3 pr-3">
                                        <p class="font-bold text-slate-900">{{ u.name }}</p>
                                        <p class="text-xs text-slate-400">{{ u.nim }}</p>
                                    </td>
                                    <td class="py-3 px-3">
                                        <span class="inline-block px-2 py-0.5 text-[11px] font-bold uppercase rounded bg-slate-100 text-slate-700">
                                            {{ u.role }}
                                        </span>
                                        <p class="text-xs text-slate-500 mt-0.5">{{ u.division?.name || '-' }}</p>
                                    </td>
                                    <td class="py-3 px-3">
                                        <span
                                            v-if="!u.is_active"
                                            class="px-2 py-0.5 text-[11px] font-semibold rounded-full bg-rose-100 text-rose-700"
                                        >
                                            Nonaktif
                                        </span>
                                        <span
                                            v-else-if="u.must_change_pass"
                                            class="px-2 py-0.5 text-[11px] font-semibold rounded-full bg-amber-100 text-amber-700"
                                        >
                                            Sandi Baku
                                        </span>
                                        <span
                                            v-else
                                            class="px-2 py-0.5 text-[11px] font-semibold rounded-full bg-emerald-100 text-emerald-700"
                                        >
                                            Aktif
                                        </span>
                                    </td>
                                    <td class="py-3 pl-3 text-right text-xs text-slate-500">
                                        {{ $formatTanggal(u.created_at) }}
                                    </td>
                                </tr>
                                <tr v-if="recentUsers.length === 0">
                                    <td colspan="4" class="py-6 text-center text-xs text-slate-400">
                                        Belum ada akun pengurus selain Super Admin.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </DashboardLayout>
</template>