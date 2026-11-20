<script setup>
import { ref, computed } from 'vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import { handleRupiahInput } from '@/Utils/formatters';

const props = defineProps({
    finances: {
        type: Array,
        default: () => [],
    },
    summary: {
        type: Object,
        default: () => ({ income: 0, expense: 0, balance: 0 }),
    },
});

const form = useForm({
    type: 'income',
    category: '',
    amount: 0,
    transaction_date: new Date().toISOString().slice(0, 10),
    description: '',
    proof: null,
});

const nominalDisplay = ref('');

const onInputNominal = (e) => {
    const res = handleRupiahInput(e.target.value);
    nominalDisplay.value = res.display;
    form.amount = res.raw;
};

const totalPemasukan = computed(() =>
    props.finances
        .filter((f) => f.type === 'income')
        .reduce((acc, item) => acc + Number(item.amount || 0), 0)
);

const totalPengeluaran = computed(() =>
    props.finances
        .filter((f) => f.type === 'expense')
        .reduce((acc, item) => acc + Number(item.amount || 0), 0)
);

const saldoAkhir = computed(() => totalPemasukan.value - totalPengeluaran.value);

const submit = () => {
    form.post(route('sekben.finances.store'), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset('category', 'amount', 'description', 'proof');
            nominalDisplay.value = '';
        },
    });
};

const hapusTransaksi = (id) => {
    if (confirm('Yakin ingin menghapus catatan transaksi ini?')) {
        router.delete(route('sekben.finances.destroy', id), {
            preserveScroll: true,
        });
    }
};
</script>

<template>
    <Head title="Arus Kas Himpunan" />

    <DashboardLayout>
        <div class="space-y-6">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900">
                    Catatan Pemasukan & Pengeluaran Himpunan
                </h1>
                <p class="text-sm text-slate-500 mt-1">
                    Kelola buku kas umum HIMATIKA secara transparan dan terarsip.
                </p>
            </div>

            <!-- Ringkasan Saldo -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Pemasukan</p>
                    <p class="text-2xl font-bold text-emerald-600 mt-1">{{ $formatRupiah(totalPemasukan) }}</p>
                </div>
                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Pengeluaran</p>
                    <p class="text-2xl font-bold text-rose-600 mt-1">{{ $formatRupiah(totalPengeluaran) }}</p>
                </div>
                <div class="bg-slate-900 text-white p-5 rounded-xl shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Saldo Kas Saat Ini</p>
                    <p class="text-2xl font-bold text-indigo-400 mt-1">{{ $formatRupiah(saldoAkhir) }}</p>
                </div>
            </div>

            <!-- Form Input Transaksi -->
            <form @submit.prevent="submit" class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Jenis Transaksi</label>
                        <select v-model="form.type" class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="income">Pemasukan</option>
                            <option value="expense">Pengeluaran</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Kategori</label>
                        <input
                            v-model="form.category"
                            type="text"
                            placeholder="Contoh: Kas Bulanan / Konsumsi"
                            class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                            required
                        />
                        <p v-if="form.errors.category" class="text-xs text-rose-600 mt-1">{{ form.errors.category }}</p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Nominal (Rp)</label>
                        <div class="relative">
                            <span class="absolute left-3 top-2 text-xs font-semibold text-slate-400">Rp</span>
                            <input
                                :value="nominalDisplay"
                                @input="onInputNominal"
                                type="text"
                                inputmode="numeric"
                                placeholder="0"
                                class="w-full pl-9 rounded-lg border-slate-300 text-sm font-semibold focus:border-indigo-500 focus:ring-indigo-500"
                                required
                            />
                        </div>
                        <p v-if="form.errors.amount" class="text-xs text-rose-600 mt-1">{{ form.errors.amount }}</p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Transaksi</label>
                        <input
                            v-model="form.transaction_date"
                            type="date"
                            class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                            required
                        />
                        <p v-if="form.errors.transaction_date" class="text-xs text-rose-600 mt-1">{{ form.errors.transaction_date }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Keterangan Detail</label>
                        <input
                            v-model="form.description"
                            type="text"
                            placeholder="Keterangan detail transaksi..."
                            class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                            required
                        />
                        <p v-if="form.errors.description" class="text-xs text-rose-600 mt-1">{{ form.errors.description }}</p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Bukti Nota / Struk (Opsional)</label>
                        <input
                            type="file"
                            accept="image/*,.pdf"
                            @change="form.proof = $event.target.files[0]"
                            class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200"
                        />
                        <p v-if="form.errors.proof" class="text-xs text-rose-600 mt-1">{{ form.errors.proof }}</p>
                    </div>
                </div>

                <div>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg shadow-sm transition disabled:opacity-50"
                    >
                        {{ form.processing ? 'Menyimpan...' : 'Simpan Transaksi' }}
                    </button>
                </div>
            </form>

            <!-- Daftar Riwayat Transaksi -->
            <div class="space-y-3">
                <div
                    v-for="item in finances"
                    :key="item.id"
                    class="bg-white p-4 sm:p-5 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between gap-4"
                >
                    <div>
                        <span
                            class="inline-block text-[11px] font-bold uppercase tracking-wider px-2 py-0.5 rounded"
                            :class="item.type === 'income' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700'"
                        >
                            {{ item.type === 'income' ? 'PEMASUKAN' : 'PENGELUARAN' }} • {{ item.category }}
                        </span>
                        <p class="text-base font-bold text-slate-900 mt-1">
                            {{ $formatRupiah(item.amount) }} — <span class="font-medium text-slate-700">{{ item.description }}</span>
                        </p>
                        <p class="text-xs text-slate-400 mt-0.5">
                            Tanggal: {{ $formatTanggal(item.transaction_date) }}
                        </p>
                    </div>

                    <div class="flex items-center gap-3">
                        <a
                            v-if="item.proof_path"
                            :href="`/storage/${item.proof_path}`"
                            target="_blank"
                            class="text-xs font-semibold text-indigo-600 hover:underline"
                        >
                            Lihat Bukti
                        </a>
                        <button
                            @click="hapusTransaksi(item.id)"
                            class="text-xs font-semibold text-rose-600 hover:text-rose-800"
                        >
                            Hapus
                        </button>
                    </div>
                </div>

                <div v-if="finances.length === 0" class="bg-white p-8 rounded-xl border border-dashed border-slate-300 text-center text-sm text-slate-400">
                    Belum ada catatan transaksi kas.
                </div>
            </div>
        </div>
    </DashboardLayout>
</template>