<script setup>
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import ToastNotification from '@/Components/ToastNotification.vue';

const props = defineProps({
    divisions: Array,
    coreLeaders: Array,
    posts: Array,
    events: Array,
    galleries: Array,
    answeredSuggestions: Array,
});

const page = usePage();
const authUser = computed(() => page.props.auth.user);
const flashSuccess = computed(() => page.props.flash?.success);

const suggestionForm = useForm({
    sender_name: '',
    sender_nim: '',
    category: 'aspirasi',
    message: '',
});

const submitSuggestion = () => {
    suggestionForm.post(route('public.suggestions.store'), {
        preserveScroll: true,
        onSuccess: () => suggestionForm.reset(),
    });
};
</script>

<template>
    <Head title="HIMATIKA - Himpunan Mahasiswa Informatika" />

    <div class="min-h-screen bg-slate-50 text-slate-800 scroll-smooth">
        <!-- Navbar -->
        <header class="sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <a href="#home" class="text-xl font-extrabold text-indigo-700 tracking-tight">HIMATIKA</a>

                <nav class="hidden md:flex items-center space-x-6 text-sm font-medium text-slate-600">
                    <a href="#home" class="hover:text-indigo-600">Home</a>
                    <a href="#about" class="hover:text-indigo-600">About</a>
                    <a href="#information" class="hover:text-indigo-600">Information</a>
                    <a href="#member" class="hover:text-indigo-600">Member</a>
                    <a href="#events" class="hover:text-indigo-600">Events</a>
                    <a href="#galeri" class="hover:text-indigo-600">Galeri</a>
                    <a href="#kotak-saran" class="hover:text-indigo-600">Kotak Saran</a>
                </nav>

                <div>
                    <Link
                        v-if="authUser"
                        :href="route(`${authUser.role}.dashboard`)"
                        class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg transition"
                    >
                        Dashboard ({{ authUser.role.toUpperCase() }})
                    </Link>
                    <Link
                        v-else
                        :href="route('login')"
                        class="px-4 py-2 bg-slate-900 hover:bg-indigo-600 text-white text-sm font-semibold rounded-lg transition"
                    >
                        Login Pengurus
                    </Link>
                </div>
            </div>
        </header>

        <!-- Home / Hero -->
        <section id="home" class="bg-gradient-to-br from-slate-900 via-indigo-950 to-slate-900 text-white py-24 px-6">
            <div class="max-w-5xl mx-auto text-center">
                <span class="inline-block px-3 py-1 bg-indigo-500/20 border border-indigo-400/30 rounded-full text-indigo-300 text-xs font-semibold mb-4">
                    Portal Resmi Himpunan Mahasiswa Informatika
                </span>
                <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight mb-6">
                    Membangun Inovasi Teknologi &amp; Solidaritas Mahasiswa
                </h1>
                <p class="text-slate-300 max-w-2xl mx-auto text-lg mb-8">
                    Pusat informasi kegiatan, agenda akademik, struktur kepengurusan, serta ruang aspirasi mahasiswa Informatika.
                </p>
                <div class="flex justify-center gap-4">
                    <a href="#events" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-500 rounded-lg font-semibold text-sm transition">
                        Lihat Agenda Events
                    </a>
                    <a href="#kotak-saran" class="px-6 py-3 bg-white/10 hover:bg-white/20 rounded-lg font-semibold text-sm transition">
                        Kirim Aspirasi
                    </a>
                </div>
            </div>
        </section>

        <!-- About -->
        <section id="about" class="py-20 max-w-6xl mx-auto px-6">
            <div class="text-center max-w-3xl mx-auto">
                <h2 class="text-3xl font-bold text-slate-900 mb-4">Tentang HIMATIKA</h2>
                <p class="text-slate-600 leading-relaxed">
                    HIMATIKA merupakan wadah pengembangan keilmuan, kepemimpinan, dan pengabdian bagi seluruh mahasiswa Program Studi Informatika untuk berkolaborasi dalam riset teknologi dan kegiatan kemahasiswaan.
                </p>
            </div>
        </section>

        <!-- Information / Berita -->
        <section id="information" class="py-20 bg-white border-y border-slate-200 px-6">
            <div class="max-w-7xl mx-auto">
                <h2 class="text-3xl font-bold text-slate-900 mb-8">Information &amp; Berita Terkini</h2>
                <div v-if="posts.length" class="grid md:grid-cols-3 gap-6">
                    <article v-for="post in posts" :key="post.id" class="border border-slate-200 rounded-xl overflow-hidden bg-slate-50 flex flex-col justify-between">
                        <div class="p-6">
                            <span class="text-xs font-bold uppercase text-indigo-600">{{ post.category }}</span>
                            <h3 class="text-lg font-bold text-slate-900 mt-1 mb-2">{{ post.title }}</h3>
                            <p class="text-sm text-slate-600 line-clamp-3">{{ post.content }}</p>
                        </div>
                    </article>
                </div>
                <p v-else class="text-slate-500 text-sm">Belum ada berita atau pengumuman yang dipublikasikan.</p>
            </div>
        </section>

        <!-- Member / Struktur Pengurus -->
        <section id="member" class="py-20 max-w-7xl mx-auto px-6">
            <h2 class="text-3xl font-bold text-slate-900 mb-2">Struktur Kepengurusan</h2>
            <p class="text-slate-600 text-sm mb-10">Jajaran pengurus aktif HIMATIKA per-divisi.</p>

            <div class="space-y-10">
                <div v-for="div in divisions" :key="div.id" class="bg-white p-6 rounded-2xl border border-slate-200">
                    <h3 class="text-xl font-bold text-indigo-700 mb-1">{{ div.name }}</h3>
                    <p class="text-xs text-slate-500 mb-6">{{ div.description }}</p>

                    <div v-if="div.users?.length" class="grid sm:grid-cols-2 md:grid-cols-4 gap-4">
                        <div v-for="member in div.users" :key="member.id" class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                            <p class="font-bold text-slate-900 text-sm">{{ member.name }}</p>
                            <p class="text-xs text-indigo-600 font-medium">{{ member.jabatan_detail }}</p>
                            <p class="text-xs text-slate-400 mt-1">NIM: {{ member.nim }} • Angkatan {{ member.angkatan || '-' }}</p>
                        </div>
                    </div>
                    <p v-else class="text-xs text-slate-400 italic">Belum ada anggota terdaftar di divisi ini.</p>
                </div>
            </div>
        </section>

        <!-- Events -->
        <section id="events" class="py-20 bg-white border-y border-slate-200 px-6">
            <div class="max-w-7xl mx-auto">
                <h2 class="text-3xl font-bold text-slate-900 mb-8">Agenda &amp; Events</h2>
                <div v-if="events.length" class="grid md:grid-cols-3 gap-6">
                    <div v-for="ev in events" :key="ev.id" class="p-6 rounded-xl border border-slate-200 bg-slate-50">
                        <span class="px-2.5 py-1 text-xs font-semibold rounded bg-indigo-100 text-indigo-700 uppercase">
                            {{ ev.status }}
                        </span>
                        <h3 class="text-lg font-bold text-slate-900 mt-3">{{ ev.title }}</h3>
                        <p class="text-xs text-slate-500 mt-1">Lokasi: {{ ev.location }}</p>
                        <p class="text-sm text-slate-600 mt-3 line-clamp-3">{{ ev.description }}</p>
                        <a
                            v-if="ev.registration_link"
                            :href="ev.registration_link"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-block mt-4 text-xs font-bold text-indigo-600 hover:underline"
                        >
                            Daftar Sekarang →
                        </a>
                    </div>
                </div>
                <p v-else class="text-slate-500 text-sm">Belum ada agenda event dalam waktu dekat.</p>
            </div>
        </section>

        <!-- Galeri -->
        <section id="galeri" class="py-20 max-w-7xl mx-auto px-6">
            <h2 class="text-3xl font-bold text-slate-900 mb-8">Galeri Kegiatan</h2>
            <div v-if="galleries.length" class="grid sm:grid-cols-2 md:grid-cols-4 gap-4">
                <div v-for="item in galleries" :key="item.id" class="rounded-xl overflow-hidden border border-slate-200 bg-white">
                    <img :src="`/storage/${item.image_path}`" :alt="item.title" class="w-full h-48 object-cover" />
                    <div class="p-3">
                        <p class="font-semibold text-sm text-slate-900">{{ item.title }}</p>
                        <p class="text-xs text-slate-500">{{ item.caption }}</p>
                    </div>
                </div>
            </div>
            <p v-else class="text-slate-500 text-sm">Dokumentasi galeri belum tersedia.</p>
        </section>

        <!-- Kotak Saran -->
        <section id="kotak-saran" class="py-20 bg-slate-900 text-white px-6">
            <div class="max-w-3xl mx-auto">
                <h2 class="text-3xl font-bold mb-2">Kotak Saran &amp; Aspirasi Mahasiswa</h2>
                <p class="text-slate-400 text-sm mb-8">Sampaikan kritik, saran, atau aspirasi tanpa perlu login (boleh anonim).</p>

                <div v-if="flashSuccess" class="mb-6 p-4 bg-emerald-600/20 border border-emerald-500 text-emerald-200 rounded-lg text-sm">
                    {{ flashSuccess }}
                </div>

                <form @submit.prevent="submitSuggestion" class="space-y-4 bg-slate-800 p-6 rounded-2xl border border-slate-700">
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs text-slate-300 mb-1">Nama Pengirim (Opsional)</label>
                            <input v-model="suggestionForm.sender_name" type="text" placeholder="Kosongkan jika anonim" class="w-full rounded-lg bg-slate-900 border-slate-700 text-sm text-white" />
                        </div>
                        <div>
                            <label class="block text-xs text-slate-300 mb-1">NIM (Opsional)</label>
                            <input v-model="suggestionForm.sender_nim" type="text" placeholder="Contoh: 2305..." class="w-full rounded-lg bg-slate-900 border-slate-700 text-sm text-white" />
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs text-slate-300 mb-1">Kategori</label>
                        <select v-model="suggestionForm.category" class="w-full rounded-lg bg-slate-900 border-slate-700 text-sm text-white">
                            <option value="aspirasi">Aspirasi</option>
                            <option value="saran">Saran</option>
                            <option value="kritik">Kritik</option>
                            <option value="keluhan">Keluhan</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs text-slate-300 mb-1">Pesan Aspirasi</label>
                        <textarea v-model="suggestionForm.message" rows="4" required placeholder="Tuliskan pesan Anda minimal 10 karakter..." class="w-full rounded-lg bg-slate-900 border-slate-700 text-sm text-white"></textarea>
                        <p v-if="suggestionForm.errors.message" class="text-xs text-rose-400 mt-1">{{ suggestionForm.errors.message }}</p>
                    </div>

                    <button type="submit" :disabled="suggestionForm.processing" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-500 rounded-lg text-sm font-semibold transition">
                        Kirim Aspirasi
                    </button>
                </form>
            </div>
        </section>
    </div>
</template>