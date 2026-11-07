<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    gallery: Object,
});

const form = useForm({
    title: props.gallery.title,
    activity_name: props.gallery.activity_name || '',
    activity_date: props.gallery.activity_date || '',
    image: null,
});

const submit = () => {
    form.transform((data) => ({
        ...data,
        _method: 'PUT',
    })).post(route('admin.galleries.update', props.gallery.id), {
        forceFormData: true,
        onSuccess: () => {
            // Begitu sukses update, langsung otomatis balik ke halaman index!
            router.visit(route('admin.galleries.index'));
        },
    });
};
</script>

<template>
    <Head title="Edit Galeri - Admin Panel" />

    <div class="min-h-screen bg-gray-900 text-gray-100 p-8 flex items-center justify-center">
        <div class="max-w-xl w-full bg-gray-800 border border-gray-700 rounded-2xl p-8 shadow-2xl">
            <div class="flex items-center justify-between mb-6">
                <h1 class="text-2xl font-bold text-white">Edit Dokumentasi Galeri</h1>
                <Link :href="route('admin.galleries.index')" class="text-sm text-indigo-400 hover:text-indigo-300">
                    &larr; Kembali
                </Link>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Judul Foto</label>
                    <input 
                        v-model="form.title" 
                        type="text" 
                        class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-2.5 text-white focus:ring-indigo-500 focus:border-indigo-500" 
                        required 
                    />
                    <div v-if="form.errors.title" class="text-red-400 text-xs mt-1">{{ form.errors.title }}</div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Nama Kegiatan</label>
                    <input 
                        v-model="form.activity_name" 
                        type="text" 
                        class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-2.5 text-white focus:ring-indigo-500 focus:border-indigo-500" 
                    />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Ganti Foto Baru (Opsional)</label>
                    <input 
                        @input="form.image = $event.target.files[0]" 
                        type="file" 
                        class="w-full text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-600 file:text-white hover:file:bg-indigo-500 cursor-pointer" 
                    />
                </div>

                <div class="flex justify-end gap-4 pt-4 border-t border-gray-700">
                    <Link :href="route('admin.galleries.index')" class="px-5 py-2.5 rounded-lg border border-gray-700 text-gray-300 hover:bg-gray-700">Batal</Link>
                    <button type="submit" :disabled="form.processing" class="px-5 py-2.5 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-500">Update Foto</button>
                </div>
            </form>
        </div>
    </div>
</template>