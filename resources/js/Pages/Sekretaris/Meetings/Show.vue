<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

const props = defineProps({ meeting: Object, users: Array });

const noteForm = useForm({
    title: props.meeting.title,
    agenda: props.meeting.agenda,
    meeting_date: props.meeting.meeting_date?.slice(0, 16),
    location: props.meeting.location,
    notulensi: props.meeting.notulensi || '',
});

const attendanceForm = useForm({
    attendances: props.users.map((u) => {
        const existing = props.meeting.attendances?.find((a) => a.user_id === u.id);
        return {
            user_id: u.id,
            name: u.name,
            nim: u.nim,
            division: u.division?.name || '-',
            status: existing ? existing.status : 'hadir',
            note: existing?.note || '',
        };
    }),
});

const saveNotulensi = () => noteForm.put(route('sekben.meetings.update', props.meeting.id), { preserveScroll: true });
const saveAttendances = () => attendanceForm.post(route('sekben.meetings.attendances.sync', props.meeting.id), { preserveScroll: true });
</script>

<template>
    <Head :title="`Rapat: ${meeting.title}`" />
    <DashboardLayout>
        <h1 class="text-2xl font-bold text-slate-900 mb-6">{{ meeting.title }}</h1>

        <form @submit.prevent="saveNotulensi" class="bg-white p-6 rounded-xl border border-slate-200 mb-8 space-y-3">
            <h2 class="font-bold text-sm text-slate-800">Notulensi Hasil Rapat</h2>
            <textarea v-model="noteForm.notulensi" rows="5" placeholder="Catat poin-poin keputusan rapat di sini..." class="w-full rounded-lg border-slate-300 text-sm"></textarea>
            <button type="submit" class="px-4 py-2 bg-slate-900 text-white text-xs font-semibold rounded-lg">Simpan Notulensi</button>
        </form>

        <form @submit.prevent="saveAttendances" class="bg-white p-6 rounded-xl border border-slate-200">
            <div class="flex justify-between items-center mb-4">
                <h2 class="font-bold text-sm text-slate-800">Daftar Presensi Pengurus</h2>
                <button type="submit" class="px-4 py-2 bg-emerald-600 text-white text-xs font-semibold rounded-lg">Simpan Presensi</button>
            </div>
            <div class="divide-y divide-slate-100">
                <div v-for="row in attendanceForm.attendances" :key="row.user_id" class="py-3 flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <p class="font-semibold text-sm text-slate-900">{{ row.name }}</p>
                        <p class="text-xs text-slate-500">{{ row.nim }} • {{ row.division }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <select v-model="row.status" class="rounded-lg border-slate-300 text-xs">
                            <option value="hadir">Hadir</option>
                            <option value="izin">Izin</option>
                            <option value="sakit">Sakit</option>
                            <option value="alfa">Alfa</option>
                        </select>
                        <input v-model="row.note" type="text" placeholder="Keterangan..." class="rounded-lg border-slate-300 text-xs" />
                    </div>
                </div>
            </div>
        </form>
    </DashboardLayout>
</template>