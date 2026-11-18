<script setup>
import { Head, useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

defineProps({ programs: Array });

const form = useForm({
    title: '',
    description: '',
    target_date: '',
});

const submit = () => {
    form.post(route('kadiv.programs.store'), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
};

const updateProgress = (prog, newProgress) => {
    router.put(route('kadiv.programs.update', prog.id), {
        title: prog.title,
        description: prog.description,
        target_date: prog.target_date,
        progress: Number(newProgress),
    }, { preserveScroll: true });
};
</script>

<template>
    <Head title="Program Kerja Divisi" />
    <DashboardLayout>
        <h1 class="text-2xl font-bold text-slate-900 mb-6">Program Kerja Divisi</h1>

        <!-- Ajukan Proker Baru -->
        <form @submit.prevent="submit" class="bg-white p-6 rounded-xl border border-slate-200 mb-8 space-y-4">
            <h2 class="font-bold text-sm text-slate-800">Ajukan Program Kerja Baru</h2>
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Nama Program Kerja</label>
                    <input v-model="form.title" type="text" required placeholder="Misal: Workshop Laravel & Vue" class="w-full rounded-lg border-slate-300 text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Target Pelaksanaan</label>
                    <input v-model="form.target_date" type="date" required class="w-full rounded-lg border-slate-300 text-sm" />
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Deskripsi &amp; Tujuan Proker</label>
                <textarea v-model="form.description" rows="3" required class="w-full rounded-lg border-slate-300 text-sm"></textarea>
            </div>
            <button type="submit" :disabled="form.processing" class="px-5 py-2 bg-indigo-600 text-white text-xs font-semibold rounded-lg">
                Ajukan ke Kahim/Wakahim
            </button>
        </form>

        <!-- Daftar Proker Divisi -->
        <div class="space-y-4">
            <div v-for="prog in programs" :key="prog.id" class="bg-white p-6 rounded-xl border border-slate-200">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="font-bold text-slate-900">{{ prog.title }}</h3>
                        <p class="text-xs text-slate-500">Target: {{ prog.target_date }}</p>
                        <p class="text-sm text-slate-600 mt-2">{{ prog.description }}</p>
                        <p v-if="prog.approval_note" class="text-xs text-amber-700 bg-amber-50 p-2 rounded mt-2">
                            Catatan Pimpinan: {{ prog.approval_note }}
                        </p>
                    </div>
                    <span class="px-3 py-1 text-xs font-bold uppercase rounded-full bg-slate-100 text-slate-800">{{ prog.status }}</span>
                </div>

                <div class="mt-4 pt-4 border-t border-slate-100 flex items-center gap-4">
                    <span class="text-xs font-medium text-slate-600">Progres: {{ prog.progress }}%</span>
                    <input
                        type="range"
                        min="0"
                        max="100"
                        step="10"
                        :value="prog.progress"
                        @change="updateProgress(prog, $event.target.value)"
                        class="w-48"
                    />
                </div>
            </div>
        </div>
    </DashboardLayout>
</template>