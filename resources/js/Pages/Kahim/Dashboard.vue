<script setup>
import { Head, Link } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

defineProps({ saldoKas: Number, pendingPrograms: Array, unreadSuggestions: Number });
</script>

<template>
    <Head title="Dashboard Kahim" />
    <DashboardLayout>
        <h1 class="text-2xl font-bold text-slate-900 mb-6">Dashboard Ketua Himpunan (Kahim)</h1>
        <div class="grid sm:grid-cols-3 gap-4 mb-8">
            <div class="bg-white p-5 rounded-xl border border-slate-200">
                <p class="text-xs text-slate-500">Saldo Kas Himpunan</p>
                <p class="text-2xl font-bold text-emerald-600 mt-1">Rp {{ Number(saldoKas).toLocaleString('id-ID') }}</p>
            </div>
            <div class="bg-white p-5 rounded-xl border border-slate-200">
                <p class="text-xs text-slate-500">Proker Menunggu ACC</p>
                <p class="text-2xl font-bold text-amber-600 mt-1">{{ pendingPrograms.length }}</p>
            </div>
            <div class="bg-white p-5 rounded-xl border border-slate-200">
                <p class="text-xs text-slate-500">Kotak Saran Belum Dibaca</p>
                <p class="text-2xl font-bold text-indigo-600 mt-1">{{ unreadSuggestions }}</p>
            </div>
        </div>
        <Link :href="route('kahim.approvals.index')" class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-semibold">
            Kelola Approval Program Kerja →
        </Link>
    </DashboardLayout>
</template>