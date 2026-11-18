<script setup>
import { Head, router } from '@inertiajs/vue3';
import DashboardLayout from '@/Layouts/DashboardLayout.vue';
import { reactive } from 'vue';

defineProps({ suggestions: Array });

const replies = reactive({});

const sendReply = (id) => {
    if (!replies[id]) return;
    router.patch(route('kadiv.cms.suggestions.reply', id), { reply: replies[id] }, { preserveScroll: true });
};
</script>

<template>
    <Head title="CMS Kotak Saran" />
    <DashboardLayout>
        <h1 class="text-2xl font-bold text-slate-900 mb-6">Kotak Saran &amp; Aspirasi Masuk</h1>

        <div class="space-y-4">
            <div v-for="s in suggestions" :key="s.id" class="bg-white p-5 rounded-xl border border-slate-200">
                <div class="flex justify-between text-xs text-slate-500 mb-2">
                    <span><strong>{{ s.sender_name || 'Anonim' }}</strong> ({{ s.sender_nim || 'Tanpa NIM' }})</span>
                    <span class="uppercase font-bold text-indigo-600">{{ s.category }}</span>
                </div>
                <p class="text-sm text-slate-800 mb-3">{{ s.message }}</p>

                <div v-if="s.reply" class="p-3 bg-emerald-50 border border-emerald-200 rounded-lg text-xs text-emerald-800">
                    <strong>Tanggapan Pengurus:</strong> {{ s.reply }}
                </div>
                <div v-else class="flex gap-2">
                    <input v-model="replies[s.id]" type="text" placeholder="Tulis tanggapan resmi..." class="flex-1 rounded-lg border-slate-300 text-xs" />
                    <button @click="sendReply(s.id)" class="px-4 py-2 bg-indigo-600 text-white text-xs font-semibold rounded-lg">Balas</button>
                </div>
            </div>
        </div>
    </DashboardLayout>
</template>