<script setup lang="ts">
import Pagination from '@/Components/App/Pagination.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { formatDateTime } from '@/lib/datetime';
import { Head, Link } from '@inertiajs/vue3';

defineProps<{ logs: any }>();
const formatBytes = (bytes: number) => bytes >= 1024 * 1024 ? `${(bytes / 1024 / 1024).toFixed(2)} MB` : `${(bytes / 1024).toFixed(1)} KB`;
</script>

<template>
    <Head title="Backup Database" />
    <AuthenticatedLayout>
        <template #header>
            <p class="page-kicker">Keamanan data</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Backup Database</h1>
        </template>

        <div class="space-y-5">
            <section class="overflow-hidden rounded-3xl bg-gradient-to-br from-emerald-600 to-slate-950 p-6 text-white shadow-xl shadow-emerald-100 dark:shadow-black/40">
                <div class="flex flex-col justify-between gap-5 lg:flex-row lg:items-end">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.25em] text-emerald-100">Backup aman</p>
                        <h2 class="mt-3 text-3xl font-bold tracking-tight">Simpan salinan database secara rutin.</h2>
                        <p class="mt-2 max-w-2xl text-sm leading-6 text-emerald-50">Backup berisi salinan database saat ini. Simpan file di flashdisk, harddisk eksternal, atau cloud sekolah.</p>
                    </div>
                    <Link :href="route('backup.store')" method="post" as="button" class="inline-flex w-full items-center justify-center rounded-2xl bg-white px-5 py-3 text-sm font-bold text-emerald-700 shadow-lg transition hover:bg-emerald-50 dark:bg-emerald-400 dark:text-slate-950 dark:hover:bg-emerald-300 sm:w-auto">Buat dan Download Backup</Link>
                </div>
            </section>

            <section class="app-card overflow-hidden">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4 dark:border-slate-800">
                    <div>
                        <h2 class="font-bold text-slate-900">Riwayat Backup</h2>
                        <p class="text-sm text-slate-500">Daftar backup yang pernah dibuat oleh admin.</p>
                    </div>
                </div>
                <div class="space-y-3 p-4 md:hidden">
                    <div v-for="log in logs.data" :key="log.id" class="mobile-list-card">
                        <p class="text-sm font-semibold text-slate-500">{{ formatDateTime(log.created_at) }}</p>
                        <p class="mt-2 break-all font-bold text-slate-900">{{ log.filename }}</p>
                        <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 text-sm dark:border-slate-800">
                            <span class="app-badge bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300">{{ formatBytes(log.size_bytes) }}</span>
                            <Link :href="route('backup.download', log.id)" class="font-semibold text-[#FF5A1E] dark:text-orange-300">Download</Link>
                        </div>
                    </div>
                    <div v-if="!logs.data.length" class="py-8 text-center text-sm text-slate-500">Belum ada backup.</div>
                </div>
                <div class="hidden overflow-x-auto md:block">
                    <table class="app-table">
                        <thead><tr><th>Waktu</th><th>File</th><th>Ukuran</th><th>Admin</th><th></th></tr></thead>
                        <tbody>
                            <tr v-for="log in logs.data" :key="log.id">
                                <td>{{ formatDateTime(log.created_at) }}</td>
                                <td class="font-semibold text-slate-900">{{ log.filename }}</td>
                                <td><span class="app-badge bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300">{{ formatBytes(log.size_bytes) }}</span></td>
                                <td>{{ log.user?.name ?? '-' }}</td>
                                <td class="text-right"><Link :href="route('backup.download', log.id)" class="font-semibold text-[#FF5A1E] hover:text-orange-700 dark:text-orange-300 dark:hover:text-orange-200">Download</Link></td>
                            </tr>
                            <tr v-if="!logs.data.length"><td colspan="5" class="py-8 text-center text-slate-500">Belum ada backup.</td></tr>
                        </tbody>
                    </table>
                </div>
            </section>
            <Pagination :links="logs.links" />
        </div>
    </AuthenticatedLayout>
</template>
