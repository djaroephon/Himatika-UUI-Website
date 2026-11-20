<script setup>
import { Head, useForm, router } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';

defineProps({ posts: Array });

const form = useForm({
    title: '',
    category: 'berita',
    content: '',
    is_published: true,
});

const submit = () => {
    form.post(route('kadiv.cms.posts.store'), {
        preserveScroll: true,
        onSuccess: () => form.reset('title', 'content'),
    });
};

const remove = (id) => {
    if (confirm('Hapus postingan ini dari halaman Welcome?')) {
        router.delete(route('kadiv.cms.posts.destroy', id), { preserveScroll: true });
    }
};
</script>

<template>
    <Head title="CMS Berita & Info" />
    <DashboardLayout>
        <h1 class="text-2xl font-bold text-slate-900 mb-6">CMS Berita &amp; Pengumuman (Kominfo)</h1>

        <form @submit.prevent="submit" class="bg-white p-6 rounded-xl border border-slate-200 mb-8 space-y-4">
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Judul Berita / Pengumuman</label>
                    <input v-model="form.title" type="text" required class="w-full rounded-lg border-slate-300 text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Kategori</label>
                    <select v-model="form.category" class="w-full rounded-lg border-slate-300 text-sm">
                        <option value="berita">Berita</option>
                        <option value="pengumuman">Pengumuman</option>
                        <option value="artikel">Artikel</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Isi Konten</label>
                <textarea v-model="form.content" rows="4" required class="w-full rounded-lg border-slate-300 text-sm"></textarea>
            </div>
            <button type="submit" :disabled="form.processing" class="px-5 py-2 bg-indigo-600 text-white text-xs font-semibold rounded-lg">
                Publikasikan ke Welcome
            </button>
        </form>

        <div class="bg-white rounded-xl border border-slate-200 divide-y divide-slate-100">
            <div v-for="post in posts" :key="post.id" class="p-4 flex justify-between items-center">
                <div>
                    <span class="text-xs font-bold uppercase text-indigo-600">{{ post.category }}</span>
                    <h3 class="font-bold text-slate-900 text-sm">{{ post.title }}</h3>
                </div>
                <button @click="remove(post.id)" class="text-xs text-rose-600 font-semibold hover:underline">Hapus</button>
            </div>
        </div>
    </DashboardLayout>
</template>