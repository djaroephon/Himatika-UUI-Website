<script setup>
import { Head, Link, useForm, router } from '@inertiajs/vue3';

const props = defineProps({
    event: Object,
});

const form = useForm({
    title: props.event.title,
    description: props.event.description || '',
    event_date: props.event.event_date ? props.event.event_date.slice(0, 16) : '',
    location: props.event.location || '',
    status: props.event.status || 'Segera Hadir',
});

const submit = () => {
    form.put(route('admin.events.update', props.event.id), {
        onSuccess: () => {
            router.visit(route('admin.events.index'));
        },
    });
};
</script>

<template>
    <Head title="Edit Agenda - Admin Panel" />

    <div class="min-h-screen bg-gray-900 text-gray-100 p-8 flex items-center justify-center">
        <div class="max-w-xl w-full bg-gray-800 border border-gray-700 rounded-2xl p-8 shadow-2xl">
            <div class="flex items-center justify-between mb-6">
                <h1 class="text-2xl font-bold text-white">Edit Agenda / Event</h1>
                <Link :href="route('admin.events.index')" class="text-sm text-indigo-400 hover:text-indigo-300">
                    &larr; Kembali
                </Link>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Judul Agenda</label>
                    <input 
                        v-model="form.title" 
                        type="text" 
                        class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-2.5 text-white focus:ring-indigo-500 focus:border-indigo-500" 
                        required 
                    />
                    <div v-if="form.errors.title" class="text-red-400 text-xs mt-1">{{ form.errors.title }}</div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Deskripsi</label>
                    <textarea 
                        v-model="form.description" 
                        rows="4" 
                        class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-2.5 text-white focus:ring-indigo-500 focus:border-indigo-500"
                    ></textarea>
                    <div v-if="form.errors.description" class="text-red-400 text-xs mt-1">{{ form.errors.description }}</div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Tanggal & Waktu</label>
                        <input 
                            v-model="form.event_date" 
                            type="datetime-local" 
                            class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-2.5 text-white focus:ring-indigo-500 focus:border-indigo-500" 
                            required 
                        />
                        <div v-if="form.errors.event_date" class="text-red-400 text-xs mt-1">{{ form.errors.event_date }}</div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Status</label>
                        <select 
                            v-model="form.status" 
                            class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-2.5 text-white focus:ring-indigo-500 focus:border-indigo-500"
                        >
                            <option value="Segera Hadir">Segera Hadir</option>
                            <option value="Buka Pendaftaran">Buka Pendaftaran</option>
                            <option value="Sedang Berlangsung">Sedang Berlangsung</option>
                            <option value="Selesai">Selesai</option>
                        </select>
                        <div v-if="form.errors.status" class="text-red-400 text-xs mt-1">{{ form.errors.status }}</div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Lokasi</label>
                    <input 
                        v-model="form.location" 
                        type="text" 
                        class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-2.5 text-white focus:ring-indigo-500 focus:border-indigo-500" 
                        required 
                    />
                    <div v-if="form.errors.location" class="text-red-400 text-xs mt-1">{{ form.errors.location }}</div>
                </div>

                <div class="flex justify-end gap-4 pt-4 border-t border-gray-700">
                    <Link :href="route('admin.events.index')" class="px-5 py-2.5 rounded-lg border border-gray-700 text-gray-300 hover:bg-gray-700">Batal</Link>
                    <button type="submit" :disabled="form.processing" class="px-5 py-2.5 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-500">Update Agenda</button>
                </div>
            </form>
        </div>
    </div>
</template>