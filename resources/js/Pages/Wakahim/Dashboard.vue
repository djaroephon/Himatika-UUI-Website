<script setup>
import { Head } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

defineProps({ divisions: Array, pendingPrograms: Array });
</script>

<template>
    <Head title="Dashboard Wakahim" />
    <DashboardLayout>
        <h1 class="text-2xl font-bold text-slate-900 mb-6">Dashboard Wakil Ketua Himpunan (Wakahim)</h1>
        <div class="grid sm:grid-cols-3 gap-4">
            <div v-for="div in divisions" :key="div.id" class="bg-white p-5 rounded-xl border border-slate-200">
                <p class="font-bold text-slate-900">{{ div.name }}</p>
                <p class="text-xs text-slate-500 mt-2">Anggota: {{ div.users_count }} • Proker: {{ div.work_programs_count }}</p>
            </div>
        </div>
    </DashboardLayout>
</template>