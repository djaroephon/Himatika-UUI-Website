<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import { ref } from 'vue';

defineProps({ programs: Array });

const activeId = ref(null);
const form = useForm({
    status: 'approved',
    approval_note: '',
});

const decide = (programId, status) => {
    form.status = status;
    form.patch(route('kahim.approvals.decide', programId), {
        preserveScroll: true,
        onSuccess: () => {
            activeId.value = null;
            form.reset('approval_note');
        },
    });
};
</script>

<template>
    <Head title="Approval Program Kerja" />
    <DashboardLayout>
        <h1 class="text-2xl font-bold text-slate-900 mb-6">Approval Program Kerja Divisi (Kahim)</h1>

        <div class="space-y-4">
            <div v-for="prog in programs" :key="prog.id" class="bg-white p-6 rounded-xl border border-slate-200">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <span class="px-2.5 py-0.5 text-xs font-bold uppercase rounded bg-indigo-100 text-indigo-700">
                            {{ prog.division?.name }}
                        </span>
                        <h2 class="text-lg font-bold text-slate-900 mt-2">{{ prog.title }}</h2>
                        <p class="text-xs text-slate-500">PIC: {{ prog.pic?.name }} • Target: {{ prog.target_date }}</p>
                        <p class="text-sm text-slate-600 mt-2">{{ prog.description }}</p>
                    </div>

                    <div class="text-right">
                        <span
                            :class="{
                                'bg-amber-100 text-amber-800': prog.status === 'pending',
                                'bg-emerald-100 text-emerald-800': prog.status === 'approved' || prog.status === 'completed',
                                'bg-rose-100 text-rose-800': prog.status === 'rejected' || prog.status === 'revision',
                            }"
                            class="px-3 py-1 text-xs font-bold uppercase rounded-full"
                        >
                            {{ prog.status }}
                        </span>
                        <p v-if="prog.approver" class="text-xs text-slate-400 mt-1">
                            Diputuskan oleh: {{ prog.approver.name }} ({{ prog.approver.role }})
                        </p>
                    </div>
                </div>

                <div class="mt-4 pt-4 border-t border-slate-100 flex flex-wrap items-center gap-3">
                    <input
                        v-model="form.approval_note"
                        type="text"
                        placeholder="Catatan keputusan / revisi (opsional)"
                        class="flex-1 min-w-[220px] rounded-lg border-slate-300 text-xs"
                    />
                    <button @click="decide(prog.id, 'approved')" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg">
                        ACC Proker
                    </button>
                    <button @click="decide(prog.id, 'revision')" class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold rounded-lg">
                        Minta Revisi
                    </button>
                    <button @click="decide(prog.id, 'rejected')" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold rounded-lg">
                        Tolak
                    </button>
                </div>
            </div>

            <p v-if="!programs.length" class="text-sm text-slate-500">Belum ada pengajuan program kerja dari divisi.</p>
        </div>
    </DashboardLayout>
</template>