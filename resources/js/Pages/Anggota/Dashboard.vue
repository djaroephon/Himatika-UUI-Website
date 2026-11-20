<script setup>
import { Head, router } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

defineProps({
    myTasks: Array,
    myCashDues: Array,
    myAttendances: Array,
    upcomingMeetings: Array,
});

const updateTask = (taskId, status) => {
    router.patch(route('anggota.tasks.update-status', taskId), { status }, { preserveScroll: true });
};
</script>

<template>
    <Head title="Dashboard Anggota" />
    <DashboardLayout>
        <h1 class="text-2xl font-bold text-slate-900 mb-6">Dashboard Anggota Divisi</h1>

        <!-- Tugas Divisi Saya -->
        <div class="bg-white p-6 rounded-xl border border-slate-200 mb-6">
            <h2 class="font-bold text-sm text-slate-800 mb-4">Tugas Proker Divisi Saya</h2>
            <div v-if="myTasks.length" class="divide-y divide-slate-100">
                <div v-for="t in myTasks" :key="t.id" class="py-3 flex justify-between items-center">
                    <div>
                        <p class="font-bold text-sm text-slate-900">{{ t.task_name }}</p>
                        <p class="text-xs text-slate-500">Proker: {{ t.work_program?.title }} • Deadline: {{ t.deadline }}</p>
                    </div>
                    <select :value="t.status" @change="updateTask(t.id, $event.target.value)" class="rounded-lg border-slate-300 text-xs">
                        <option value="todo">To Do</option>
                        <option value="in_progress">In Progress</option>
                        <option value="done">Done</option>
                    </select>
                </div>
            </div>
            <p v-else class="text-xs text-slate-500">Belum ada tugas yang diberikan oleh Kepala Divisi.</p>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            <!-- Status Uang Kas Pribadi -->
            <div class="bg-white p-6 rounded-xl border border-slate-200">
                <h2 class="font-bold text-sm text-slate-800 mb-4">Status Iuran Kas Pribadi</h2>
                <div v-if="myCashDues.length" class="space-y-2">
                    <div v-for="c in myCashDues" :key="c.id" class="flex justify-between text-xs p-2.5 rounded bg-slate-50">
                        <span>Bulan {{ c.month }}/{{ c.year }} (Rp {{ Number(c.amount).toLocaleString('id-ID') }})</span>
                        <span :class="c.status === 'lunas' ? 'text-emerald-600 font-bold' : 'text-rose-600 font-bold'" class="uppercase">
                            {{ c.status.replace('_', ' ') }}
                        </span>
                    </div>
                </div>
                <p v-else class="text-xs text-slate-500">Belum ada catatan tagihan kas.</p>
            </div>

            <!-- Riwayat Absensi Rapat -->
            <div class="bg-white p-6 rounded-xl border border-slate-200">
                <h2 class="font-bold text-sm text-slate-800 mb-4">Riwayat Kehadiran Rapat</h2>
                <div v-if="myAttendances.length" class="space-y-2">
                    <div v-for="a in myAttendances" :key="a.id" class="flex justify-between text-xs p-2.5 rounded bg-slate-50">
                        <span>{{ a.meeting?.title }}</span>
                        <span class="uppercase font-bold text-indigo-600">{{ a.status }}</span>
                    </div>
                </div>
                <p v-else class="text-xs text-slate-500">Belum ada riwayat presensi rapat.</p>
            </div>
        </div>
    </DashboardLayout>
</template>