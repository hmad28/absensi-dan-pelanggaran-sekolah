<script setup lang="ts">
import Icon from '@/Components/App/Icon.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';

const props = defineProps<{
    sourceType: 'attendance' | 'violation';
    sourceId: string;
    student: any;
    summary: Record<string, any>;
    preview: { recipient_name: string | null; recipient_phone: string; message: string; handoff_url: string };
    prepareRoute: string;
}>();

const prepare = () => router.post(props.prepareRoute);
</script>

<template>
    <Head title="Preview WhatsApp" />
    <AuthenticatedLayout>
        <template #header>
            <p class="page-kicker">Preview pesan</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">WhatsApp {{ summary.label }}</h1>
        </template>

        <div class="grid gap-5 xl:grid-cols-[1fr_420px]">
            <section class="app-card p-5">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <span class="app-badge bg-[#99CC33]/15 text-[#1A1D20] dark:bg-[#99CC33]/20 dark:text-[#99CC33]">{{ sourceType }}</span>
                        <h2 class="mt-3 text-xl font-black text-slate-900">{{ student.full_name }}</h2>
                        <p class="mt-1 text-sm text-slate-500">{{ student.class_name }} · NIS {{ student.nis }}</p>
                    </div>
                    <Icon name="send" class="h-8 w-8 text-[#FF5A1E]" />
                </div>

                <dl class="mt-5 grid gap-3 sm:grid-cols-2">
                    <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-800">
                        <dt class="text-xs font-bold uppercase tracking-[0.16em] text-slate-400">Wali</dt>
                        <dd class="mt-1 font-semibold text-slate-900">{{ preview.recipient_name ?? student.guardian_name ?? '-' }}</dd>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-800">
                        <dt class="text-xs font-bold uppercase tracking-[0.16em] text-slate-400">Nomor WhatsApp</dt>
                        <dd class="mt-1 font-semibold text-slate-900">{{ preview.recipient_phone }}</dd>
                    </div>
                    <div v-for="(value, key) in summary" :key="key" class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-800">
                        <dt class="text-xs font-bold uppercase tracking-[0.16em] text-slate-400">{{ key }}</dt>
                        <dd class="mt-1 font-semibold text-slate-900">{{ value ?? '-' }}</dd>
                    </div>
                </dl>
            </section>

            <section class="app-card p-5">
                <h2 class="text-lg font-bold text-slate-900">Isi pesan</h2>
                <p class="mt-1 text-sm text-slate-500">Pesan akan dicatat, lalu WhatsApp dibuka di tab baru.</p>
                <textarea class="app-input mt-4 min-h-72 w-full leading-6" readonly :value="preview.message"></textarea>
                <div class="mt-4 grid gap-3">
                    <button type="button" class="app-button-primary inline-flex items-center justify-center gap-2" @click="prepare">
                        <Icon name="send" class="h-4 w-4" /> Catat & Buka WhatsApp
                    </button>
                    <a :href="preview.handoff_url" target="_blank" rel="noopener noreferrer" class="app-button-secondary inline-flex items-center justify-center gap-2">
                        <Icon name="send" class="h-4 w-4" /> Buka Tanpa Mencatat
                    </a>
                </div>
            </section>
        </div>
    </AuthenticatedLayout>
</template>
