<script setup>
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

defineProps({ meetings: Array });

const form = useForm({ title: '', agenda: '', meeting_date: '', location: '' });

const submit = () => {
    form.post(route('sekben.meetings.store'), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
};

const remove = (id) => {
    if (confirm('Hapus jadwal rapat ini?')) {
        router.delete(route('sekben.meetings.destroy', id), { preserveScroll: true });
    }
};
</script>

<template>
    <Head title="Jadwal & Absensi Rapat" />
    <DashboardLayout>
        <h1 class="text-2xl font-bold text-slate-900 mb-6">Jadwal Rapat &amp; Presensi Pengurus</h1>

        <form @submit.prevent="submit" class="bg-white p-6 rounded-xl border border-slate-200 mb-8 space-y-4">
            <div class="grid sm:grid-cols-3 gap-4">
                <input v-model="form.title" type="text" required placeholder="Judul Rapat (Misal: Rapat Pleno 1)" class="rounded-lg border-slate-300 text-sm" />
                <input v-model="form.meeting_date" type="datetime-local" required class="rounded-lg border-slate-300 text-sm" />
                <input v-model="form.location" type="text" required placeholder="Ruang Rapat / Google Meet" class="rounded-lg border-slate-300 text-sm" />
            </div>
            <textarea v-model="form.agenda" rows="2" required placeholder="Agenda pembahasan rapat..." class="w-full rounded-lg border-slate-300 text-sm"></textarea>
            <button type="submit" :disabled="form.processing" class="px-5 py-2 bg-indigo-600 text-white text-xs font-semibold rounded-lg">
                + Buat Jadwal Rapat
            </button>
        </form>

        <div class="bg-white rounded-xl border border-slate-200 divide-y divide-slate-100">
            <div v-for="m in meetings" :key="m.id" class="p-4 flex justify-between items-center">
                <div>
                    <h3 class="font-bold text-slate-900 text-sm">{{ m.title }}</h3>
                    <p class="text-xs text-slate-500">{{ m.location }} • {{ m.attendances_count }} data absensi</p>
                </div>
                <div class="space-x-3">
                    <Link :href="route('sekben.meetings.show', m.id)" class="px-3 py-1.5 bg-indigo-600 text-white text-xs font-semibold rounded">
                        Absensi &amp; Notulensi
                    </Link>
                    <button @click="remove(m.id)" class="text-xs text-rose-600 font-semibold">Hapus</button>
                </div>
            </div>
        </div>
    </DashboardLayout>
</template>