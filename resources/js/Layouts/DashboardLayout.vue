<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();
const user = computed(() => page.props.auth.user);
const flash = computed(() => page.props.flash);

const menus = computed(() => {
    const role = user.value?.role;
    if (role === 'superadmin') {
        return [
            { label: 'Dashboard', route: 'superadmin.dashboard' },
            { label: 'Kelola Akun Pengurus', route: 'superadmin.users.index' },
            { label: 'Master Divisi', route: 'superadmin.divisions.index' },
        ];
    }
    if (role === 'kahim') {
        return [
            { label: 'Dashboard Eksekutif', route: 'kahim.dashboard' },
            { label: 'Approval Proker', route: 'kahim.approvals.index' },
        ];
    }
    if (role === 'wakahim') {
        return [
            { label: 'Dashboard Internal', route: 'wakahim.dashboard' },
            { label: 'Backup ACC Proker', route: 'wakahim.approvals.index' },
            { label: 'Evaluasi Keaktifan', route: 'wakahim.evaluations.index' },
        ];
    }
    if (role === 'sekben') {
        return [
            { label: 'Dashboard Sekben', route: 'sekben.dashboard' },
            { label: 'Jadwal & Absensi Rapat', route: 'sekben.meetings.index' },
            { label: 'Arsip Surat & Berkas', route: 'sekben.documents.index' },
            { label: 'Arus Kas Himpunan', route: 'sekben.finances.index' },
            { label: 'Iuran Kas Pengurus', route: 'sekben.cash-dues.index' },
        ];
    }
    if (role === 'kadiv') {
        const base = [
            { label: 'Dashboard Divisi', route: 'kadiv.dashboard' },
            { label: 'Program Kerja Divisi', route: 'kadiv.programs.index' },
        ];
        if (user.value?.is_kominfo) {
            base.push(
                { label: 'CMS: Berita & Info', route: 'kadiv.cms.posts.index' },
                { label: 'CMS: Events', route: 'kadiv.cms.events.index' },
                { label: 'CMS: Galeri', route: 'kadiv.cms.galleries.index' },
                { label: 'CMS: Kotak Saran', route: 'kadiv.cms.suggestions.index' },
            );
        }
        return base;
    }
    return [
        { label: 'Dashboard Anggota', route: 'anggota.dashboard' },
    ];
});
</script>

<template>
    <div class="min-h-screen bg-slate-100 flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-slate-900 text-white flex flex-col justify-between shrink-0">
            <div>
                <div class="p-6 border-b border-slate-800">
                    <Link :href="route('welcome')" class="text-xl font-bold tracking-wider text-indigo-400">
                        HIMATIKA
                    </Link>
                    <p class="text-xs text-slate-400 mt-1 uppercase">{{ user?.role }} Panel</p>
                </div>

                <nav class="p-4 space-y-1">
                    <Link
                        v-for="item in menus"
                        :key="item.route"
                        :href="route(item.route)"
                        :class="[
                            route().current(item.route)
                                ? 'bg-indigo-600 text-white'
                                : 'text-slate-300 hover:bg-slate-800 hover:text-white',
                            'block px-4 py-2.5 rounded-lg text-sm font-medium transition'
                        ]"
                    >
                        {{ item.label }}
                    </Link>
                </nav>
            </div>

            <div class="p-4 border-t border-slate-800">
                <div class="mb-3">
                    <p class="text-sm font-semibold truncate">{{ user?.name }}</p>
                    <p class="text-xs text-slate-400">NIM: {{ user?.nim }}</p>
                    <p v-if="user?.division" class="text-xs text-indigo-400">{{ user.division.name }}</p>
                </div>
                <Link
                    :href="route('logout')"
                    method="post"
                    as="button"
                    class="w-full text-center py-2 px-3 bg-rose-600 hover:bg-rose-700 rounded-lg text-xs font-semibold transition"
                >
                    Keluar (Logout)
                </Link>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-8 overflow-y-auto">
            <div v-if="flash?.success" class="mb-6 p-4 bg-emerald-100 border border-emerald-400 text-emerald-800 rounded-lg text-sm">
                {{ flash.success }}
            </div>
            <div v-if="flash?.error" class="mb-6 p-4 bg-rose-100 border border-rose-400 text-rose-800 rounded-lg text-sm">
                {{ flash.error }}
            </div>

            <slot />
        </main>
    </div>
</template>