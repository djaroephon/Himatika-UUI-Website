<script setup>
import { Head } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

defineProps({ programs: Array, divisionMembers: Array });
</script>

<template>
    <Head title="Dashboard Kepala Divisi" />
    <DashboardLayout>
        <h1 class="text-2xl font-bold text-slate-900 mb-6">Dashboard Kepala Divisi</h1>
        <p class="text-sm text-slate-600">Total Proker Divisi: <strong>{{ programs.length }}</strong> • Anggota Divisi: <strong>{{ divisionMembers.length }}</strong></p>
    </DashboardLayout>
</template>