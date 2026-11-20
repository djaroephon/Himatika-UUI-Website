<script setup>
import { Head, useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

defineProps({ events: Array, divisions: Array });

const form = useForm({
    division_id: '',
    title: '',
    description: '',
    event_date: '',
    location: '',
    registration_link: '',
    status: 'upcoming',
});

const submit = () => {
    form.post(route('kadiv.cms.events.store'), {
        preserveScroll: true,
        onSuccess: () => form.reset('title', 'description', 'event_date', 'location', 'registration_link'),
    });
};

const remove = (id) => {
    if (confirm('Hapus event ini?')) {
        router.delete(route('kadiv.cms.events.destroy', id), { preserveScroll: true });
    }
};
</script>

<template>
    <Head title="CMS Events" />
    <DashboardLayout>
        <h1 class="text-2xl font-bold text-slate-900 mb-6">CMS Agenda &amp; Events (Kominfo)</h1>

        <form @submit.prevent="submit" class="bg-white p-6 rounded-xl border border-slate-200 mb-8 space-y-4">
            <div class="grid sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Nama Event</label>
                    <input v-model="form.title" type="text" required class="w-full rounded-lg border-slate-300 text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Waktu Pelaksanaan</label>
                    <input v-model="form.event_date" type="datetime-local" required class="w-full rounded-lg border-slate-300 text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Lokasi</label>
                    <input v-model="form.location" type="text" required placeholder="Aula Kampus / Zoom" class="w-full rounded-lg border-slate-300 text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Divisi Pelaksana</label>
                    <select v-model="form.division_id" class="w-full rounded-lg border-slate-300 text-sm">
                        <option value="">Umum / Himpunan</option>
                        <option v-for="d in divisions" :key="d.id" :value="d.id">{{ d.name }}</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Link Pendaftaran (Opsional)</label>
                    <input v-model="form.registration_link" type="url" placeholder="https://..." class="w-full rounded-lg border-slate-300 text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Status</label>
                    <select v-model="form.status" class="w-full rounded-lg border-slate-300 text-sm">
                        <option value="upcoming">Upcoming</option>
                        <option value="ongoing">Ongoing</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Deskripsi Event</label>
                <textarea v-model="form.description" rows="3" required class="w-full rounded-lg border-slate-300 text-sm"></textarea>
            </div>
            <button type="submit" :disabled="form.processing" class="px-5 py-2 bg-indigo-600 text-white text-xs font-semibold rounded-lg">
                Publikasikan Event
            </button>
        </form>

        <div class="bg-white rounded-xl border border-slate-200 divide-y divide-slate-100">
            <div v-for="ev in events" :key="ev.id" class="p-4 flex justify-between items-center">
                <div>
                    <span class="text-xs font-bold uppercase text-indigo-600">{{ ev.status }} • {{ ev.location }}</span>
                    <h3 class="font-bold text-slate-900 text-sm">{{ ev.title }}</h3>
                </div>
                <button @click="remove(ev.id)" class="text-xs text-rose-600 font-semibold hover:underline">Hapus</button>
            </div>
        </div>
    </DashboardLayout>
</template>