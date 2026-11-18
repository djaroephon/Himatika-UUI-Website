<script setup>
import { Head, useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

defineProps({ divisions: Array });

const form = useForm({ name: '', description: '' });

const submit = () => {
    form.post(route('superadmin.divisions.store'), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
};

const remove = (div) => {
    if (confirm(`Hapus divisi ${div.name}?`)) {
        router.delete(route('superadmin.divisions.destroy', div.id), { preserveScroll: true });
    }
};
</script>

<template>
    <Head title="Master Divisi" />
    <DashboardLayout>
        <h1 class="text-2xl font-bold text-slate-900 mb-6">Master Divisi HIMATIKA</h1>

        <form @submit.prevent="submit" class="bg-white p-6 rounded-xl border border-slate-200 mb-6 flex flex-col sm:flex-row gap-3">
            <input v-model="form.name" type="text" required placeholder="Nama Divisi Baru" class="flex-1 rounded-lg border-slate-300 text-sm" />
            <input v-model="form.description" type="text" placeholder="Deskripsi singkat divisi" class="flex-1 rounded-lg border-slate-300 text-sm" />
            <button type="submit" class="px-5 py-2 bg-indigo-600 text-white text-xs font-semibold rounded-lg">Tambah Divisi</button>
        </form>

        <div class="bg-white rounded-xl border border-slate-200 divide-y divide-slate-100">
            <div v-for="div in divisions" :key="div.id" class="p-4 flex items-center justify-between">
                <div>
                    <p class="font-bold text-slate-900 text-sm">{{ div.name }} <span class="text-xs text-slate-400">({{ div.slug }})</span></p>
                    <p class="text-xs text-slate-500">{{ div.description }} • {{ div.users_count }} anggota</p>
                </div>
                <button v-if="div.slug !== 'kominfo'" @click="remove(div)" class="text-xs text-rose-600 font-semibold hover:underline">Hapus</button>
            </div>
        </div>
    </DashboardLayout>
</template>