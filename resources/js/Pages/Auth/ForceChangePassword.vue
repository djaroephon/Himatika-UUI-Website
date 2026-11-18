<script setup>
import { Head, useForm } from '@inertiajs/vue3';

const form = useForm({
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.put(route('password.force.update'), {
        onFinish: () => form.reset(),
    });
};
</script>

<template>
    <Head title="Wajib Ganti Password Baru" />

    <div class="min-h-screen flex items-center justify-center bg-slate-900 px-4">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8">
            <div class="mb-6">
                <span class="px-2.5 py-1 bg-amber-100 text-amber-800 text-xs font-bold rounded">Keamanan Akun</span>
                <h1 class="text-xl font-bold text-slate-900 mt-2">Buat Password Baru Anda</h1>
                <p class="text-xs text-slate-500 mt-1">
                    Anda sedang menggunakan password baku dari Super Admin. Demi keamanan, ganti dengan password pribadi (minimal 8 karakter, kombinasi huruf &amp; angka).
                </p>
            </div>

            <form @submit.prevent="submit" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700">Password Baru</label>
                    <input v-model="form.password" type="password" required class="mt-1 block w-full rounded-lg border-slate-300" />
                    <p v-if="form.errors.password" class="mt-1 text-xs text-rose-600">{{ form.errors.password }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700">Konfirmasi Password Baru</label>
                    <input v-model="form.password_confirmation" type="password" required class="mt-1 block w-full rounded-lg border-slate-300" />
                </div>

                <button type="submit" :disabled="form.processing" class="w-full py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg text-sm">
                    Simpan Password &amp; Lanjut ke Dashboard
                </button>
            </form>
        </div>
    </div>
</template>