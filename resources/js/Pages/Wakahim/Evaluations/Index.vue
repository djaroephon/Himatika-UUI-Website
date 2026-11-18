<script setup>
import { Head } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

defineProps({ members: Array });
</script>

<template>
    <Head title="Evaluasi Keaktifan Pengurus" />
    <DashboardLayout>
        <h1 class="text-2xl font-bold text-slate-900 mb-6">Rekap Evaluasi Keaktifan Pengurus</h1>

        <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Nama &amp; Divisi</th>
                        <th class="px-4 py-3">Rapat Hadir</th>
                        <th class="px-4 py-3">Rapat Alfa</th>
                        <th class="px-4 py-3">Tugas Selesai</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr v-for="m in members" :key="m.id">
                        <td class="px-4 py-3">
                            <p class="font-bold text-slate-900">{{ m.name }}</p>
                            <p class="text-xs text-slate-500">{{ m.division?.name || 'BPH' }} • {{ m.jabatan_detail }}</p>
                        </td>
                        <td class="px-4 py-3 text-emerald-600 font-bold">{{ m.hadir_count }}x</td>
                        <td class="px-4 py-3 text-rose-600 font-bold">{{ m.alfa_count }}x</td>
                        <td class="px-4 py-3 text-indigo-600 font-bold">{{ m.done_tasks_count }} tugas</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </DashboardLayout>
</template>