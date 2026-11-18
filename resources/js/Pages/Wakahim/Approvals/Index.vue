<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

defineProps({ programs: Array });

const form = useForm({ status: 'approved', approval_note: '' });

const decide = (programId, status) => {
    form.status = status;
    form.patch(route('wakahim.approvals.decide', programId), {
        preserveScroll: true,
        onSuccess: () => form.reset('approval_note'),
    });
};
</script>

<template>
    <Head title="Backup ACC Proker" />
    <DashboardLayout>
        <h1 class="text-2xl font-bold text-slate-900 mb-6">Backup Approval Program Kerja (Wakahim)</h1>

        <div class="space-y-4">
            <div v-for="prog in programs" :key="prog.id" class="bg-white p-6 rounded-xl border border-slate-200">
                <div class="flex justify-between items-start">
                    <div>
                        <span class="px-2.5 py-0.5 text-xs font-bold uppercase rounded bg-indigo-100 text-indigo-700">{{ prog.division?.name }}</span>
                        <h2 class="text-lg font-bold text-slate-900 mt-2">{{ prog.title }}</h2>
                        <p class="text-sm text-slate-600 mt-1">{{ prog.description }}</p>
                    </div>
                    <span class="px-3 py-1 text-xs font-bold uppercase rounded-full bg-slate-100 text-slate-800">{{ prog.status }}</span>
                </div>

                <div class="mt-4 pt-4 border-t border-slate-100 flex flex-wrap gap-3">
                    <input v-model="form.approval_note" type="text" placeholder="Catatan Wakahim (opsional)" class="flex-1 rounded-lg border-slate-300 text-xs" />
                    <button @click="decide(prog.id, 'approved')" class="px-4 py-2 bg-emerald-600 text-white text-xs font-semibold rounded-lg">ACC Proker</button>
                    <button @click="decide(prog.id, 'revision')" class="px-4 py-2 bg-amber-500 text-white text-xs font-semibold rounded-lg">Revisi</button>
                    <button @click="decide(prog.id, 'rejected')" class="px-4 py-2 bg-rose-600 text-white text-xs font-semibold rounded-lg">Tolak</button>
                </div>
            </div>
        </div>
    </DashboardLayout>
</template>