<script setup>
import { Head, useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import { ref } from 'vue';

defineProps({
    users: Array,
    divisions: Array,
    defaultPasswordHint: String,
});

const form = useForm({
    nim: '',
    name: '',
    division_id: '',
    role: 'anggota',
    jabatan_detail: '',
    angkatan: '2025',
    is_public: true,
});

const editingUser = ref(null);
const editForm = useForm({
    nim: '',
    name: '',
    division_id: '',
    role: 'anggota',
    jabatan_detail: '',
    angkatan: '',
    is_public: true,
    reset_to_default: false,
});

const submit = () => {
    form.post(route('superadmin.users.store'), {
        preserveScroll: true,
        onSuccess: () => form.reset('nim', 'name', 'jabatan_detail'),
    });
};

const openEdit = (user) => {
    editingUser.value = user;
    editForm.nim = user.nim;
    editForm.name = user.name;
    editForm.division_id = user.division_id || '';
    editForm.role = user.role;
    editForm.jabatan_detail = user.jabatan_detail || '';
    editForm.angkatan = user.angkatan || '';
    editForm.is_public = Boolean(user.is_public);
    editForm.reset_to_default = false;
};

const submitEdit = () => {
    editForm.put(route('superadmin.users.update', editingUser.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            editingUser.value = null;
        },
    });
};

const resetPassword = (user) => {
    if (confirm(`Reset password ${user.name} (${user.nim}) ke password baku sistem?`)) {
        router.patch(route('superadmin.users.reset-password', user.id), {}, { preserveScroll: true });
    }
};

const toggleActive = (user) => {
    router.patch(route('superadmin.users.toggle-active', user.id), {}, { preserveScroll: true });
};

const deleteUser = (user) => {
    if (confirm(`HAPUS PERMANEN akun ${user.name} (${user.nim})? Data tidak bisa dikembalikan.`)) {
        router.delete(route('superadmin.users.destroy', user.id), { preserveScroll: true });
    }
};
</script>

<template>
    <Head title="Kelola Akun Pengurus" />
    <DashboardLayout>
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-slate-900">Kelola Akun Pengurus &amp; Anggota</h1>
            <p class="text-xs text-slate-500 mt-1">{{ defaultPasswordHint }}</p>
        </div>

        <!-- Form Tambah Pengurus -->
        <form @submit.prevent="submit" class="bg-white p-6 rounded-xl border border-slate-200 mb-8 space-y-4">
            <h2 class="font-bold text-slate-800 text-sm">Tambah Akun Baru</h2>
            <div class="grid sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">NIM</label>
                    <input v-model="form.nim" type="text" required placeholder="Contoh: 230590304001" class="w-full rounded-lg border-slate-300 text-sm" />
                    <p v-if="form.errors.nim" class="text-xs text-rose-600 mt-1">{{ form.errors.nim }}</p>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Nama Lengkap</label>
                    <input v-model="form.name" type="text" required placeholder="Nama Pengurus" class="w-full rounded-lg border-slate-300 text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Role Sistem</label>
                    <select v-model="form.role" class="w-full rounded-lg border-slate-300 text-sm">
                        <option value="kahim">Kahim</option>
                        <option value="wakahim">Wakahim</option>
                        <option value="sekben">Sekben (Sekretaris &amp; Bendahara)</option>
                        <option value="kadiv">Kadiv</option>
                        <option value="anggota">Anggota</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Divisi</label>
                    <select v-model="form.division_id" class="w-full rounded-lg border-slate-300 text-sm">
                        <option value="">-- Pilih Divisi --</option>
                        <option v-for="div in divisions" :key="div.id" :value="div.id">{{ div.name }}</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Detail Jabatan</label>
                    <input v-model="form.jabatan_detail" type="text" required placeholder="Misal: Sekretaris & Bendahara" class="w-full rounded-lg border-slate-300 text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Angkatan</label>
                    <input v-model="form.angkatan" type="text" placeholder="2025" class="w-full rounded-lg border-slate-300 text-sm" />
                </div>
            </div>

            <div class="flex items-center justify-between pt-2">
                <label class="flex items-center gap-2 text-xs text-slate-600">
                    <input v-model="form.is_public" type="checkbox" class="rounded border-slate-300 text-indigo-600" />
                    <span>Tampilkan di Struktur Kepengurusan (Halaman Welcome)</span>
                </label>

                <button type="submit" :disabled="form.processing" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg">
                    + Buat Akun Pengurus
                </button>
            </div>
        </form>

        <!-- Modal / Panel Edit Pengurus (Untuk Koreksi Typo atau Pergantian Kepengurusan) -->
        <div v-if="editingUser" class="fixed inset-0 z-50 bg-slate-900/60 flex items-center justify-center p-4">
            <form @submit.prevent="submitEdit" class="bg-white w-full max-w-xl p-6 rounded-2xl shadow-xl space-y-4">
                <div class="flex justify-between items-center border-b pb-3">
                    <h3 class="font-bold text-slate-900">Edit Data / Pergantian Pengurus</h3>
                    <button type="button" @click="editingUser = null" class="text-slate-400 hover:text-slate-600 text-sm font-bold">✕</button>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">NIM</label>
                        <input v-model="editForm.nim" type="text" required class="w-full rounded-lg border-slate-300 text-sm" />
                        <p v-if="editForm.errors.nim" class="text-xs text-rose-600 mt-1">{{ editForm.errors.nim }}</p>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Nama Lengkap</label>
                        <input v-model="editForm.name" type="text" required class="w-full rounded-lg border-slate-300 text-sm" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Role Sistem</label>
                        <select v-model="editForm.role" class="w-full rounded-lg border-slate-300 text-sm">
                            <option value="kahim">Kahim</option>
                            <option value="wakahim">Wakahim</option>
                            <option value="sekben">Sekben</option>
                            <option value="kadiv">Kadiv</option>
                            <option value="anggota">Anggota</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Divisi</label>
                        <select v-model="editForm.division_id" class="w-full rounded-lg border-slate-300 text-sm">
                            <option value="">-- Non-Divisi --</option>
                            <option v-for="div in divisions" :key="div.id" :value="div.id">{{ div.name }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Detail Jabatan</label>
                        <input v-model="editForm.jabatan_detail" type="text" required class="w-full rounded-lg border-slate-300 text-sm" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Angkatan</label>
                        <input v-model="editForm.angkatan" type="text" class="w-full rounded-lg border-slate-300 text-sm" />
                    </div>
                </div>

                <div class="space-y-2 pt-2 border-t">
                    <label class="flex items-center gap-2 text-xs text-slate-600">
                        <input v-model="editForm.is_public" type="checkbox" class="rounded border-slate-300 text-indigo-600" />
                        <span>Tampilkan di Halaman Welcome</span>
                    </label>
                    <label class="flex items-center gap-2 text-xs text-amber-700 font-medium">
                        <input v-model="editForm.reset_to_default" type="checkbox" class="rounded border-slate-300 text-amber-600" />
                        <span>Reset password ke baku sistem (centang jika pergantian ke orang baru)</span>
                    </label>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="editingUser = null" class="px-4 py-2 bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg">Batal</button>
                    <button type="submit" :disabled="editForm.processing" class="px-5 py-2 bg-indigo-600 text-white text-xs font-semibold rounded-lg">Simpan Perubahan</button>
                </div>
            </form>
        </div>

        <!-- Tabel Daftar Akun -->
        <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">NIM &amp; Nama</th>
                        <th class="px-4 py-3">Role / Divisi</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr v-for="u in users" :key="u.id">
                        <td class="px-4 py-3">
                            <p class="font-bold text-slate-900">{{ u.name }}</p>
                            <p class="text-xs text-slate-500">NIM: {{ u.nim }} • {{ u.jabatan_detail }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 text-xs font-bold uppercase rounded bg-indigo-100 text-indigo-700">{{ u.role }}</span>
                            <p class="text-xs text-slate-500 mt-1">{{ u.division?.name || 'Non-Divisi' }}</p>
                        </td>
                        <td class="px-4 py-3 text-xs space-y-1">
                            <div>
                                <span :class="u.is_active ? 'text-emerald-600 font-semibold' : 'text-rose-600 font-semibold'">
                                    {{ u.is_active ? '● Aktif' : '● Nonaktif' }}
                                </span>
                            </div>
                            <div v-if="u.must_change_pass" class="text-amber-600 font-medium">
                                ⚠ Wajib ganti password
                            </div>
                        </td>
                        <td class="px-4 py-3 text-right space-x-1.5 whitespace-nowrap">
                            <template v-if="u.role !== 'superadmin'">
                                <button @click="openEdit(u)" class="px-2.5 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded">
                                    Edit
                                </button>
                                <button @click="resetPassword(u)" class="px-2.5 py-1.5 bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold rounded">
                                    Reset Pass
                                </button>
                                <button @click="toggleActive(u)" class="px-2.5 py-1.5 bg-slate-600 hover:bg-slate-700 text-white text-xs font-semibold rounded">
                                    {{ u.is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                                <button @click="deleteUser(u)" class="px-2.5 py-1.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold rounded">
                                    Hapus
                                </button>
                            </template>
                            <span v-else class="text-xs text-slate-400 italic">System Root</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </DashboardLayout>
</template>