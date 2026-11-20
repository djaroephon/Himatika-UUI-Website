<script setup>
import { Head, useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

const props = defineProps({ dues: Array, filter: Object });

const genForm = useForm({
    month: props.filter.month,
    year: props.filter.year,
    amount: 15000,
});

const generate = () => genForm.post(route('sekben.cash-dues.generate'), { preserveScroll: true });
const toggle = (id) => router.patch(route('sekben.cash-dues.toggle', id), {}, { preserveScroll: true });
</script>

<template>
    <Head title="Iuran Kas Pengurus" />
    <DashboardLayout>
        <h1 class="text-2xl font-bold text-slate-900 mb-6">Tracking Iuran Kas Bulanan Pengurus</h1>

        <form @submit.prevent="generate" class="bg-white p-5 rounded-xl border border-slate-200 mb-6 flex flex-wrap items-center gap-3">
            <input v-model="genForm.month" type="number" min="1" max="12" class="w-24 rounded-lg border-slate-300 text-sm" placeholder="Bulan" />
            <input v-model="genForm.year" type="number" min="2025" class="w-28 rounded-lg border-slate-300 text-sm" placeholder="Tahun" />
            <input v-model="genForm.amount" type="number" min="1000" class="w-36 rounded-lg border-slate-300 text-sm" placeholder="Nominal Kas" />
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-xs font-semibold rounded-lg">
                Generate Tagihan Bulan Ini
            </button>
        </form>

        <div class="bg-white rounded-xl border border-slate-200 divide-y divide-slate-100">
            <div v-for="d in dues" :key="d.id" class="p-4 flex justify-between items-center">
                <div>
                    <p class="font-bold text-sm text-slate-900">{{ d.user?.name }} ({{ d.user?.nim }})</p>
                    <p class="text-xs text-slate-500">{{ d.user?.division?.name || 'BPH' }} • Rp {{ Number(d.amount).toLocaleString('id-ID') }}</p>
                </div>
                <button
                    @click="toggle(d.id)"
                    :class="d.status === 'lunas' ? 'bg-emerald-600 text-white' : 'bg-rose-100 text-rose-700'"
                    class="px-3 py-1.5 text-xs font-bold rounded-lg uppercase"
                >
                    {{ d.status.replace('_', ' ') }}
                </button>
            </div>
        </div>
    </DashboardLayout>
</template>