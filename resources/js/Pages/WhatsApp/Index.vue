<script setup lang="ts">
import Icon from '@/Components/App/Icon.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { formatDate } from '@/lib/datetime';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { onMounted, ref } from 'vue';

const props = defineProps<{ messages: any; filters: { message_type?: string } }>();
const page = usePage();
const messageType = ref(props.filters.message_type ?? '');

const applyFilter = () => {
    router.get(route('whatsapp.index'), { message_type: messageType.value }, { preserveState: true, preserveScroll: true });
};

onMounted(() => {
    const flash = (page.props.flash ?? {}) as any;
    if (flash.handoffUrl) {
        window.open(flash.handoffUrl, '_blank', 'noopener,noreferrer');
    }

    if (Array.isArray(flash.handoffUrls)) {
        flash.handoffUrls.forEach((url: string) => window.open(url, '_blank', 'noopener,noreferrer'));
    }
});
</script>

<template>
    <Head title="Kirim WhatsApp" />
    <AuthenticatedLayout>
        <template #header>
            <p class="page-kicker">Manual handoff</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Kirim WhatsApp</h1>
        </template>

        <div class="space-y-5">
            <section class="overflow-hidden rounded-[2rem] bg-[#1A1D20] text-white shadow-xl shadow-slate-200 dark:border dark:border-slate-800 dark:shadow-black/40">
                <div class="grid gap-6 p-6 lg:grid-cols-[1fr_auto] lg:items-center">
                    <div>
                        <span class="inline-flex items-center gap-2 rounded-full bg-[#99CC33]/20 px-3 py-1 text-xs font-bold uppercase tracking-[0.16em] text-[#99CC33]">
                            <Icon name="send" class="h-4 w-4" /> wa.me
                        </span>
                        <h2 class="mt-4 text-2xl font-black tracking-tight">Preview dulu, lalu buka WhatsApp</h2>
                        <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-300">Sistem mencatat pesan yang disiapkan. Pengiriman tetap dilakukan manual oleh staf lewat WhatsApp Web/aplikasi.</p>
                    </div>
                    <Link :href="route('whatsapp.broadcast')" class="inline-flex items-center justify-center gap-2 rounded-2xl bg-[#FF5A1E] px-5 py-3 text-sm font-bold text-white shadow-lg shadow-orange-950/30 transition hover:-translate-y-0.5">
                        <Icon name="send" class="h-4 w-4" /> Broadcast Kelas
                    </Link>
                </div>
            </section>

            <section class="app-card p-5">
                <div class="grid gap-3 border-b border-slate-100 pb-5 dark:border-slate-800 lg:grid-cols-3">
                    <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-800/80">
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#FF5A1E]">1. Dari sumber</p>
                        <p class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-300">Buka detail absensi atau pelanggaran, lalu pilih tombol kirim WhatsApp kalau tersedia.</p>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-800/80">
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#FF5A1E]">2. Preview</p>
                        <p class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-300">Cek isi pesan dan nomor wali. Klik <b>Catat & Buka WhatsApp</b> untuk membuat riwayat.</p>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-800/80">
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#FF5A1E]">3. Kirim manual</p>
                        <p class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-300">WhatsApp terbuka di tab baru. Staf tetap harus menekan tombol kirim di WhatsApp.</p>
                    </div>
                </div>

                <div class="mt-5 flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Riwayat pesan</h2>
                        <p class="mt-1 text-sm text-slate-500">Status <b>prepared</b> berarti link WhatsApp sudah dibuat, bukan bukti pesan terkirim.</p>
                    </div>
                    <label class="text-sm font-semibold text-slate-700">
                        Jenis pesan
                        <select v-model="messageType" class="app-input mt-2 w-full min-w-52" @change="applyFilter">
                            <option value="">Semua</option>
                            <option value="attendance">Absensi</option>
                            <option value="violation">Pelanggaran</option>
                        </select>
                    </label>
                </div>

                <div class="mt-5 hidden overflow-hidden rounded-2xl border border-slate-100 dark:border-slate-800 lg:block">
                    <table class="app-table">
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>Siswa</th>
                                <th>Wali</th>
                                <th>Jenis</th>
                                <th>Status</th>
                                <th>Staf</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="item in messages.data" :key="item.id">
                                <td>{{ formatDate(item.created_at) }}</td>
                                <td>
                                    <div class="font-semibold text-slate-900">{{ item.student?.full_name ?? '-' }}</div>
                                    <div class="text-xs text-slate-500">{{ item.student?.school_class?.display_name ?? item.student?.schoolClass?.display_name ?? '-' }}</div>
                                </td>
                                <td>
                                    <div>{{ item.recipient_name ?? '-' }}</div>
                                    <div class="text-xs text-slate-500">{{ item.recipient_phone }}</div>
                                </td>
                                <td><span class="app-badge bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300">{{ item.message_type }}</span></td>
                                <td><span class="app-badge bg-amber-50 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300">{{ item.status }}</span></td>
                                <td>{{ item.sender?.name ?? '-' }}</td>
                                <td class="text-right"><a :href="item.handoff_url" target="_blank" rel="noopener noreferrer" class="app-button-secondary inline-flex items-center gap-2"><Icon name="send" class="h-4 w-4" /> Buka</a></td>
                            </tr>
                            <tr v-if="messages.data.length === 0"><td colspan="7" class="text-center text-slate-500">Belum ada pesan.</td></tr>
                        </tbody>
                    </table>
                </div>

                <div class="mt-5 space-y-3 lg:hidden">
                    <article v-for="item in messages.data" :key="item.id" class="mobile-list-card dark:border-slate-800 dark:bg-slate-900">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="font-bold text-slate-900">{{ item.student?.full_name ?? '-' }}</p>
                                <p class="text-xs text-slate-500">{{ item.recipient_phone }} · {{ formatDate(item.created_at) }}</p>
                            </div>
                            <span class="app-badge bg-amber-50 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300">{{ item.status }}</span>
                        </div>
                        <a :href="item.handoff_url" target="_blank" rel="noopener noreferrer" class="app-button-secondary mt-4 inline-flex w-full items-center justify-center gap-2"><Icon name="send" class="h-4 w-4" /> Buka WhatsApp</a>
                    </article>
                </div>
            </section>
        </div>
    </AuthenticatedLayout>
</template>
