<script setup>
import { ref } from 'vue'
import { Head, Link, useForm, router } from '@inertiajs/vue3'

const props = defineProps({
    users: Object,
    filters: Object,
})

const search = ref(props.filters.search || '')
const roleFilter = ref(props.filters.role || '')

const handleSearch = () => {
    router.get(route('superadmin.users.index'), {
        search: search.value,
        role: roleFilter.value,
    }, { preserveState: true })
}

// Modal State
const isModalOpen = ref(false)
const isEditMode = ref(false)
const selectedUserId = ref(null)

const form = useForm({
    name: '',
    nim: '',
    email: '',
    password: '',
    role: 'anggota',
    division: 'Media',
    is_active: true,
})

const openCreateModal = () => {
    isEditMode.value = false
    form.reset()
    isModalOpen.value = true
}

const openEditModal = (user) => {
    isEditMode.value = true
    selectedUserId.value = user.id
    form.name = user.name
    form.nim = user.nim || ''
    form.email = user.email
    form.password = '' // Kosongkan jika tak ingin diubah
    form.role = user.role
    form.division = user.division || 'Media'
    form.is_active = Boolean(user.is_active)
    isModalOpen.value = true
}

const submitForm = () => {
    if (isEditMode.value) {
        form.put(route('superadmin.users.update', selectedUserId.value), {
            onSuccess: () => { isModalOpen.value = false; form.reset(); }
        })
    } else {
        form.post(route('superadmin.users.store'), {
            onSuccess: () => { isModalOpen.value = false; form.reset(); }
        })
    }
}

const deleteUser = (user) => {
    if (confirm(`Yakin mau hapus pengurus ${user.name}?`)) {
        router.delete(route('superadmin.users.destroy', user.id))
    }
}
</script>

<template>
    <Head title="Kelola Pengurus - Super Admin" />

    <div class="min-h-screen bg-gray-900 text-gray-100 p-8">
        <div class="max-w-7xl mx-auto">
            <!-- Header -->
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-white">Kelola Pengurus & User</h1>
                    <p class="text-gray-400 text-sm mt-1">Super Admin Control Panel — Himatika Upgrading System</p>
                </div>
                <div class="flex gap-3">
                    <Link :href="route('dashboard')" class="px-4 py-2 bg-gray-800 rounded-lg text-sm border border-gray-700 hover:bg-gray-700">
                        ← Dashboard
                    </Link>
                    <button @click="openCreateModal" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 rounded-lg text-sm font-semibold">
                        + Tambah Pengurus
                    </button>
                </div>
            </div>

            <!-- Filter & Search -->
            <div class="bg-gray-800/40 p-4 rounded-xl border border-gray-800 mb-6 flex flex-wrap gap-4 items-center">
                <input
                    v-model="search"
                    @input="handleSearch"
                    type="text"
                    placeholder="Cari Nama / NIM / Email..."
                    class="bg-gray-900 border border-gray-700 rounded-lg px-4 py-2 text-sm text-white w-64 focus:outline-none focus:border-indigo-500"
                />

                <select
                    v-model="roleFilter"
                    @change="handleSearch"
                    class="bg-gray-900 border border-gray-700 rounded-lg px-4 py-2 text-sm text-white focus:outline-none focus:border-indigo-500"
                >
                    <option value="">-- Semua Role --</option>
                    <option value="super_admin">Super Admin</option>
                    <option value="admin_cms">Admin CMS</option>
                    <option value="kahim">Kahim</option>
                    <option value="wakahim">Wakahim</option>
                    <option value="sekretaris">Sekretaris</option>
                    <option value="bendahara">Bendahara</option>
                    <option value="kadiv">Kadiv</option>
                    <option value="anggota">Anggota</option>
                </select>
            </div>

            <!-- Table -->
            <div class="bg-gray-800/40 rounded-xl border border-gray-800 overflow-hidden">
                <table class="w-full text-left text-sm text-gray-300">
                    <thead class="bg-gray-800 text-gray-400 text-xs uppercase border-b border-gray-700">
                        <tr>
                            <th class="px-6 py-4">Nama & NIM</th>
                            <th class="px-6 py-4">Email</th>
                            <th class="px-6 py-4">Role & Divisi</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800">
                        <tr v-for="user in users.data" :key="user.id" class="hover:bg-gray-800/50">
                            <td class="px-6 py-4">
                                <div class="font-bold text-white">{{ user.name }}</div>
                                <div class="text-xs text-gray-500">{{ user.nim || 'NIM -' }}</div>
                            </td>
                            <td class="px-6 py-4">{{ user.email }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-indigo-500/20 text-indigo-400 uppercase">
                                    {{ user.role }}
                                </span>
                                <div class="text-xs text-gray-400 mt-1">{{ user.division || '-' }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span :class="user.is_active ? 'text-emerald-400 bg-emerald-500/10' : 'text-red-400 bg-red-500/10'" class="px-2 py-0.5 rounded text-xs">
                                    {{ user.is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <button @click="openEditModal(user)" class="text-indigo-400 hover:text-indigo-300 text-xs font-semibold">Edit</button>
                                <button @click="deleteUser(user)" class="text-red-400 hover:text-red-300 text-xs font-semibold">Hapus</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Form Tambah/Edit -->
        <div v-if="isModalOpen" class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4 z-50">
            <div class="bg-gray-800 border border-gray-700 rounded-2xl w-full max-w-md p-6">
                <h3 class="text-lg font-bold text-white mb-4">
                    {{ isEditMode ? 'Edit Data Pengurus' : 'Tambah Pengurus Baru' }}
                </h3>

                <form @submit.prevent="submitForm" class="space-y-4">
                    <div>
                        <label class="text-xs text-gray-400 block mb-1">Nama Lengkap</label>
                        <input v-model="form.name" type="text" required class="w-full bg-gray-900 border border-gray-700 rounded-lg p-2.5 text-sm text-white" />
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="text-xs text-gray-400 block mb-1">NIM</label>
                            <input v-model="form.nim" type="text" class="w-full bg-gray-900 border border-gray-700 rounded-lg p-2.5 text-sm text-white" />
                        </div>
                        <div>
                            <label class="text-xs text-gray-400 block mb-1">Divisi</label>
                            <select v-model="form.division" class="w-full bg-gray-900 border border-gray-700 rounded-lg p-2.5 text-sm text-white">
                                <option value="DPH">DPH</option>
                                <option value="Riset">Riset</option>
                                <option value="Humas">Humas</option>
                                <option value="Agama">Agama</option>
                                <option value="Media">Media</option>
                                <option value="Minat Bakat">Minat Bakat</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="text-xs text-gray-400 block mb-1">Email</label>
                        <input v-model="form.email" type="email" required class="w-full bg-gray-900 border border-gray-700 rounded-lg p-2.5 text-sm text-white" />
                    </div>

                    <div>
                        <label class="text-xs text-gray-400 block mb-1">Password {{ isEditMode ? '(Kosongkan jika tak diubah)' : '' }}</label>
                        <input v-model="form.password" type="password" :required="!isEditMode" class="w-full bg-gray-900 border border-gray-700 rounded-lg p-2.5 text-sm text-white" />
                    </div>

                    <div>
                        <label class="text-xs text-gray-400 block mb-1">Role Pengurus</label>
                        <select v-model="form.role" class="w-full bg-gray-900 border border-gray-700 rounded-lg p-2.5 text-sm text-white">
                            <option value="super_admin">Super Admin</option>
                            <option value="admin_cms">Admin CMS</option>
                            <option value="kahim">Kahim</option>
                            <option value="wakahim">Wakahim</option>
                            <option value="sekretaris">Sekretaris</option>
                            <option value="bendahara">Bendahara</option>
                            <option value="kadiv">Kadiv</option>
                            <option value="anggota">Anggota</option>
                        </select>
                    </div>

                    <div v-if="isEditMode" class="flex items-center gap-2 pt-2">
                        <input v-model="form.is_active" type="checkbox" id="is_active" class="rounded border-gray-700 bg-gray-900" />
                        <label for="is_active" class="text-xs text-gray-300">Status Akun Aktif</label>
                    </div>

                    <div class="flex justify-end gap-3 pt-4">
                        <button type="button" @click="isModalOpen = false" class="px-4 py-2 bg-gray-700 rounded-lg text-xs font-semibold">Batal</button>
                        <button type="submit" :disabled="form.processing" class="px-4 py-2 bg-indigo-600 rounded-lg text-xs font-semibold hover:bg-indigo-500">
                            {{ form.processing ? 'Menyimpan...' : 'Simpan Data' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>