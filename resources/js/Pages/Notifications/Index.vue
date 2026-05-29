<script setup lang="ts">
import Pagination from '@/Components/App/Pagination.vue';
import Icon from '@/Components/App/Icon.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { formatDate } from '@/lib/datetime';
import { Head, router } from '@inertiajs/vue3';

const props = defineProps<{ notifications: any }>();

const typeLabel = (type: string) => {
    if (type === 'attendance_absent') return 'Absensi';
    if (type === 'heavy_violation') return 'Pelanggaran Berat';
    if (type === 'violation_threshold') return 'Batas Poin';
    if (type === 'monthly_recap') return 'Rekap Bulanan';

    return 'Notifikasi';
};

const markRead = (id: string) => router.patch(route('notifications.read', id), {}, { preserveScroll: true });
const markAllRead = () => router.patch(route('notifications.read-all'), {}, { preserveScroll: true });
</script>

<template>
    <Head title="Notifikasi" />

    <AuthenticatedLayout>
        <template #header>
            <p class="page-kicker">Pemberitahuan</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 dark:text-slate-100">Notifikasi</h1>
        </template>

        <div class="space-y-5">
            <section class="app-card p-5">
                <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900 dark:text-slate-100">Pusat notifikasi sekolah</h2>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Notifikasi Alpha, pelanggaran berat, batas poin, dan rekap bulanan.</p>
                    </div>
                    <button type="button" class="app-button-secondary gap-2" @click="markAllRead">
                        <Icon name="check-circle" class="h-4 w-4" />
                        Tandai semua dibaca
                    </button>
                </div>
            </section>

            <section class="space-y-3">
                <article v-for="item in notifications.data" :key="item.id" class="app-card p-5" :class="item.read_at ? 'opacity-75' : ''">
                    <div class="flex flex-col justify-between gap-4 md:flex-row md:items-start">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="app-badge bg-[#FF5A1E]/10 text-[#FF5A1E]">{{ typeLabel(item.type) }}</span>
                                <span v-if="!item.read_at" class="app-badge bg-emerald-50 text-emerald-700 dark:bg-emerald-400/10 dark:text-emerald-300">Baru</span>
                                <span class="text-xs font-semibold text-slate-400">{{ formatDate(item.created_at) }}</span>
                            </div>
                            <h2 class="mt-3 text-base font-bold text-slate-900 dark:text-slate-100">{{ item.title }}</h2>
                            <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">{{ item.message }}</p>
                            <p v-if="item.student" class="mt-3 text-xs font-semibold text-slate-500 dark:text-slate-400">
                                {{ item.student.full_name }} · {{ item.student.school_class?.display_name ?? '-' }}
                            </p>
                        </div>
                        <button v-if="!item.read_at" type="button" class="app-button-primary shrink-0" @click="markRead(item.id)">Sudah dibaca</button>
                    </div>
                </article>

                <div v-if="!notifications.data.length" class="app-card p-8 text-center text-sm text-slate-500 dark:text-slate-400">Belum ada notifikasi.</div>
            </section>

            <Pagination :links="notifications.links" />
        </div>
    </AuthenticatedLayout>
</template>
