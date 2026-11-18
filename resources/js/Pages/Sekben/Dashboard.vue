<script setup>
import { Head } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

defineProps({
    saldo: Number,
    unpaidDuesCount: Number,
    totalDocuments: Number,
    recentMeetings: Array,
});
</script>

<template>
    <Head title="Dashboard Sekben" />
    <DashboardLayout>
        <h1 class="text-2xl font-bold text-slate-900 mb-6">Dashboard Sekretaris &amp; Bendahara (Sekben)</h1>

        <div class="grid sm:grid-cols-3 gap-4 mb-8">
            <div class="bg-white p-5 rounded-xl border border-slate-200">
                <p class="text-xs text-slate-500">Saldo Kas Himpunan</p>
                <p class="text-2xl font-bold text-emerald-600 mt-1">Rp {{ Number(saldo).toLocaleString('id-ID') }}</p>
            </div>
            <div class="bg-white p-5 rounded-xl border border-slate-200">
                <p class="text-xs text-slate-500">Tagihan Kas Belum Lunas</p>
                <p class="text-2xl font-bold text-rose-600 mt-1">{{ unpaidDuesCount }} Tagihan</p>
            </div>
            <div class="bg-white p-5 rounded-xl border border-slate-200">
                <p class="text-xs text-slate-500">Total Arsip Surat &amp; Berkas</p>
                <p class="text-2xl font-bold text-indigo-600 mt-1">{{ totalDocuments }} Dokumen</p>
            </div>
        </div>
    </DashboardLayout>
</template>