<script setup>
import { Head } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

defineProps({ stats: Object });
</script>

<template>
    <Head title="Dashboard Super Admin" />
    <DashboardLayout>
        <h1 class="text-2xl font-bold text-slate-900 mb-6">Dashboard Super Admin</h1>
        <div class="grid sm:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-xl border border-slate-200">
                <p class="text-xs text-slate-500">Total Pengurus</p>
                <p class="text-2xl font-bold mt-1">{{ stats.total_users }}</p>
            </div>
            <div class="bg-white p-5 rounded-xl border border-slate-200">
                <p class="text-xs text-slate-500">Akun Aktif</p>
                <p class="text-2xl font-bold text-emerald-600 mt-1">{{ stats.active_users }}</p>
            </div>
            <div class="bg-white p-5 rounded-xl border border-slate-200">
                <p class="text-xs text-slate-500">Total Divisi</p>
                <p class="text-2xl font-bold text-indigo-600 mt-1">{{ stats.total_divisions }}</p>
            </div>
            <div class="bg-white p-5 rounded-xl border border-slate-200">
                <p class="text-xs text-slate-500">Belum Ganti Password Baku</p>
                <p class="text-2xl font-bold text-amber-600 mt-1">{{ stats.pending_password_resets }}</p>
            </div>
        </div>
    </DashboardLayout>
</template>