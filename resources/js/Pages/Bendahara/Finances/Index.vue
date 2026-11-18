<script setup>
import { Head, useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

defineProps({ finances: Array });

const form = useForm({
    type: 'pemasukan',
    category: '',
    amount: '',
    transaction_date: '',
    description: '',
    proof_file: null,
});

const submit = () => {
    form.post(route('sekben.finances.store'), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
};

const remove = (id) => {
    if (confirm('Hapus catatan transaksi ini?')) {
        router.delete(route('sekben.finances.destroy', id), { preserveScroll: true });
    }
};
</script>

<template>
    <Head title="Arus Kas Himpunan" />
    <DashboardLayout>
        <h1 class="text-2xl font-bold text-slate-900 mb-6">Catatan Pemasukan &amp; Pengeluaran Himpunan</h1>

        <form @submit.prevent="submit" class="bg-white p-6 rounded-xl border border-slate-200 mb-8 space-y-4">
            <div class="grid sm:grid-cols-4 gap-4">
                <select v-model="form.type" class="rounded-lg border-slate-300 text-sm">
                    <option value="pemasukan">Pemasukan (+)</option>
                    <option value="pengeluaran">Pengeluaran (-)</option>
                </select>
                <input v-model="form.category" type="text" required placeholder="Kategori (Kas / Konsumsi)" class="rounded-lg border-slate-300 text-sm" />
                <input v-model="form.amount" type="number" min="100" required placeholder="Nominal (Rp)" class="rounded-lg border-slate-300 text-sm" />
                <input v-model="form.transaction_date" type="date" required class="rounded-lg border-slate-300 text-sm" />
            </div>
            <div class="grid sm:grid-cols-2 gap-4">
                <input v-model="form.description" type="text" required placeholder="Keterangan detail transaksi..." class="rounded-lg border-slate-300 text-sm" />
                <input @input="form.proof_file = $event.target.files[0]" type="file" accept=".jpg,.jpeg,.png,.webp,.pdf" class="text-xs text-slate-600" />
            </div>
            <button type="submit" :disabled="form.processing" class="px-5 py-2 bg-indigo-600 text-white text-xs font-semibold rounded-lg">
                Simpan Transaksi
            </button>
        </form>

        <div class="bg-white rounded-xl border border-slate-200 divide-y divide-slate-100">
            <div v-for="f in finances" :key="f.id" class="p-4 flex justify-between items-center">
                <div>
                    <span :class="f.type === 'pemasukan' ? 'text-emerald-600' : 'text-rose-600'" class="text-xs font-bold uppercase">
                        {{ f.type }} • {{ f.category }}
                    </span>
                    <h3 class="font-bold text-sm text-slate-900">Rp {{ Number(f.amount).toLocaleString('id-ID') }} — {{ f.description }}</h3>
                    <p class="text-xs text-slate-500">{{ f.transaction_date }}</p>
                </div>
                <button @click="remove(f.id)" class="text-xs text-rose-600 font-semibold">Hapus</button>
            </div>
        </div>
    </DashboardLayout>
</template>