<script setup>
import { Head, useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

defineProps({
    documents: {
        type: Array,
        default: () => [],
    },
});

const form = useForm({
    title: '',
    document_number: '',
    category: 'surat_masuk',
    document_date: new Date().toISOString().slice(0, 10),
    file: null,
});

const submit = () => {
    form.post(route('sekben.documents.store'), {
        preserveScroll: true,
        onSuccess: () => form.reset('title', 'document_number', 'file'),
    });
};

const hapusDokumen = (id) => {
    if (confirm('Yakin ingin menghapus arsip dokumen ini?')) {
        router.delete(route('sekben.documents.destroy', id), {
            preserveScroll: true,
        });
    }
};

const labelKategori = (cat) => {
    return {
        surat_masuk: 'SURAT MASUK',
        surat_keluar: 'SURAT KELUAR',
        proposal: 'PROPOSAL',
        lpj: 'LPJ',
    }[cat] || cat.toUpperCase();
};
</script>

<template>
    <Head title="Arsip Surat & Berkas" />

    <DashboardLayout>
        <div class="space-y-6">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900">
                    Arsip Surat Masuk/Keluar & Berkas Organisasi
                </h1>
                <p class="text-sm text-slate-500 mt-1">
                    Penyimpanan dokumen resmi HIMATIKA (format PDF, DOC, atau DOCX).
                </p>
            </div>

            <form @submit.prevent="submit" class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Judul Dokumen</label>
                        <input
                            v-model="form.title"
                            type="text"
                            placeholder="Contoh: Surat Undangan Rapat"
                            class="w-full rounded-lg border-slate-300 text-sm"
                            required
                        />
                        <p v-if="form.errors.title" class="text-xs text-rose-600 mt-1">{{ form.errors.title }}</p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Nomor Surat / Berkas</label>
                        <input
                            v-model="form.document_number"
                            type="text"
                            placeholder="001/HIMATIKA/XI/2026"
                            class="w-full rounded-lg border-slate-300 text-sm"
                        />
                        <p v-if="form.errors.document_number" class="text-xs text-rose-600 mt-1">{{ form.errors.document_number }}</p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Kategori</label>
                        <select v-model="form.category" class="w-full rounded-lg border-slate-300 text-sm">
                            <option value="surat_masuk">Surat Masuk</option>
                            <option value="surat_keluar">Surat Keluar</option>
                            <option value="proposal">Proposal</option>
                            <option value="lpj">LPJ</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Dokumen</label>
                        <input
                            v-model="form.document_date"
                            type="date"
                            class="w-full rounded-lg border-slate-300 text-sm"
                            required
                        />
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">File Dokumen (PDF / DOC / DOCX)</label>
                    <input
                        type="file"
                        accept=".pdf,.doc,.docx"
                        @change="form.file = $event.target.files[0]"
                        class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200"
                        required
                    />
                    <p v-if="form.errors.file" class="text-xs text-rose-600 mt-1">{{ form.errors.file }}</p>
                </div>

                <div>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg shadow-sm transition disabled:opacity-50"
                    >
                        {{ form.processing ? 'Mengunggah...' : 'Upload ke Arsip' }}
                    </button>
                </div>
            </form>

            <div class="space-y-3">
                <div
                    v-for="doc in documents"
                    :key="doc.id"
                    class="bg-white p-4 sm:p-5 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between gap-4"
                >
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-indigo-600">
                            {{ labelKategori(doc.category) }}
                        </span>
                        <h3 class="text-base font-bold text-slate-900 mt-0.5">{{ doc.title }}</h3>
                        <p class="text-xs text-slate-500 mt-0.5">
                            No: {{ doc.document_number || '-' }} • Tanggal: {{ $formatTanggal(doc.document_date) }}
                        </p>
                    </div>

                    <div class="flex items-center gap-4">
                        <a
                            :href="`/storage/${doc.file_path}`"
                            target="_blank"
                            class="text-xs font-semibold text-indigo-600 hover:underline"
                        >
                            Download
                        </a>
                        <button
                            @click="hapusDokumen(doc.id)"
                            class="text-xs font-semibold text-rose-600 hover:text-rose-800"
                        >
                            Hapus
                        </button>
                    </div>
                </div>

                <div v-if="documents.length === 0" class="bg-white p-8 rounded-xl border border-dashed border-slate-300 text-center text-sm text-slate-400">
                    Belum ada arsip dokumen yang diunggah.
                </div>
            </div>
        </div>
    </DashboardLayout>
</template>