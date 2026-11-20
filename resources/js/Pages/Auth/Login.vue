<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    nim: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <Head title="Login Pengurus HIMATIKA" />

    <div class="min-h-screen flex items-center justify-center bg-slate-900 px-4">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8">
            <div class="mb-6 text-center">
                <Link :href="route('welcome')" class="text-2xl font-extrabold text-indigo-700">HIMATIKA</Link>
                <p class="text-sm text-slate-500 mt-1">Login Khusus Pengurus &amp; Anggota Terdaftar</p>
            </div>

            <form @submit.prevent="submit" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700">NIM (Nomor Induk Mahasiswa)</label>
                    <input
                        v-model="form.nim"
                        type="text"
                        required
                        autofocus
                        placeholder="Masukkan NIM Anda"
                        class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    />
                    <p v-if="form.errors.nim" class="mt-1 text-xs text-rose-600">{{ form.errors.nim }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700">Password</label>
                    <input
                        v-model="form.password"
                        type="password"
                        required
                        placeholder="••••••••"
                        class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    />
                    <p v-if="form.errors.password" class="mt-1 text-xs text-rose-600">{{ form.errors.password }}</p>
                </div>

                <div class="flex items-center justify-between text-xs text-slate-600">
                    <label class="flex items-center gap-2">
                        <input v-model="form.remember" type="checkbox" class="rounded border-slate-300 text-indigo-600" />
                        <span>Ingat sesi saya</span>
                    </label>
                    <span>Lupa password? Hubungi Super Admin</span>
                </div>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="w-full py-2.5 px-4 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg text-sm transition"
                >
                    Masuk ke Dashboard
                </button>
            </form>
        </div>
    </div>
</template>