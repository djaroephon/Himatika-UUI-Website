<script setup>
import { Head, useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

defineProps({ documents: Array });

const form = useForm({
    title: '',
    letter_number: '',
    type: 'surat_keluar',
    document_date: '',
    file: null,
});

const submit = () => {
    form.post(route('sekben.documents.store'), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
};

const remove = (id) => {
    if (confirm('Hapus dokumen arsip ini?')) {
        router.delete(route('sekben.documents.destroy', id), { preserveScroll: true });
    }
};
</script>

<template>
    <Head title="Arsip Surat & Berkas" />
    <DashboardLayout>
        <h1 class="text-2xl font-bold text-slate-900 mb-6">Arsip Surat Masuk/Keluar &amp; Berkas Organisasi</h1>

        <form @submit.prevent="submit" class="bg-white p-6 rounded-xl border border-slate-200 mb-8 space-y-4">
            <div class="grid sm:grid-cols-3 gap-4">
                <input v-model="form.title" type="text" required placeholder="Perihal / Judul Dokumen" class="rounded-lg border-slate-300 text-sm" />
                <input v-model="form.letter_number" type="text" placeholder="Nomor Surat (Opsional)" class="rounded-lg border-slate-300 text-sm" />
                <select v-model="form.type" class="rounded-lg border-slate-300 text-sm">
                    <option value="surat_masuk">Surat Masuk</option>
                    <option value="surat_keluar">Surat Keluar</option>
                    <option value="proposal">Proposal</option>
                    <option value="lpj">LPJ</option>
                    <option value="lainnya">Lainnya</option>
                </select>
                <input v-model="form.document_date" type="date" required class="rounded-lg border-slate-300 text-sm" />
                <input @input="form.file = $event.target.files[0]" type="file" accept=".pdf,.doc,.docx" required class="sm:col-span-2 text-xs text-slate-600" />
            </div>
            <p v-if="form.errors.file" class="text-xs text-rose-600">{{ form.errors.file }}</p>
            <button type="submit" :disabled="form.processing" class="px-5 py-2 bg-indigo-600 text-white text-xs font-semibold rounded-lg">
                Upload ke Arsip
            </button>
        </form>

        <div class="bg-white rounded-xl border border-slate-200 divide-y divide-slate-100">
            <div v-for="doc in documents" :key="doc.id" class="p-4 flex justify-between items-center">
                <div>
                    <span class="text-xs font-bold uppercase text-indigo-600">{{ doc.type.replace('_', ' ') }}</span>
                    <h3 class="font-bold text-sm text-slate-900">{{ doc.title }}</h3>
                    <p class="text-xs text-slate-500">No: {{ doc.letter_number || '-' }} • Tanggal: {{ doc.document_date }}</p>
                </div>
                <div class="space-x-3">
                    <a :href="`/storage/${doc.file_path}`" target="_blank" class="text-xs text-indigo-600 font-semibold hover:underline">Download</a>
                    <button @click="remove(doc.id)" class="text-xs text-rose-600 font-semibold">Hapus</button>
                </div>
            </div>
        </div>
    </DashboardLayout>
</template>