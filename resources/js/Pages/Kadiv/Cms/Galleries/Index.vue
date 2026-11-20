<script setup>
import { Head, useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

defineProps({ galleries: Array });

const form = useForm({
    title: '',
    caption: '',
    event_date: '',
    image: null,
});

const submit = () => {
    form.post(route('kadiv.cms.galleries.store'), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
};

const remove = (id) => {
    if (confirm('Hapus foto dari galeri?')) {
        router.delete(route('kadiv.cms.galleries.destroy', id), { preserveScroll: true });
    }
};
</script>

<template>
    <Head title="CMS Galeri" />
    <DashboardLayout>
        <h1 class="text-2xl font-bold text-slate-900 mb-6">CMS Galeri Dokumentasi (Kominfo)</h1>

        <form @submit.prevent="submit" class="bg-white p-6 rounded-xl border border-slate-200 mb-8 space-y-4">
            <div class="grid sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Judul Foto</label>
                    <input v-model="form.title" type="text" required class="w-full rounded-lg border-slate-300 text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Tanggal Kegiatan</label>
                    <input v-model="form.event_date" type="date" class="w-full rounded-lg border-slate-300 text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">File Foto (JPG/PNG/WEBP, Max 3MB)</label>
                    <input @input="form.image = $event.target.files[0]" type="file" accept="image/*" required class="w-full text-xs text-slate-600" />
                    <p v-if="form.errors.image" class="text-xs text-rose-600 mt-1">{{ form.errors.image }}</p>
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Caption Singkat</label>
                <input v-model="form.caption" type="text" class="w-full rounded-lg border-slate-300 text-sm" />
            </div>
            <button type="submit" :disabled="form.processing" class="px-5 py-2 bg-indigo-600 text-white text-xs font-semibold rounded-lg">
                Upload Foto Galeri
            </button>
        </form>

        <div class="grid sm:grid-cols-3 gap-4">
            <div v-for="g in galleries" :key="g.id" class="bg-white rounded-xl border border-slate-200 overflow-hidden">
                <img :src="`/storage/${g.image_path}`" :alt="g.title" class="w-full h-40 object-cover" />
                <div class="p-3 flex justify-between items-center">
                    <p class="font-bold text-xs text-slate-800 truncate">{{ g.title }}</p>
                    <button @click="remove(g.id)" class="text-xs text-rose-600 font-semibold">Hapus</button>
                </div>
            </div>
        </div>
    </DashboardLayout>
</template>