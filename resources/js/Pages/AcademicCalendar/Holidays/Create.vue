<script setup lang="ts">
import Icon from '@/Components/App/Icon.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';

const query = new URLSearchParams(usePage().url.split('?')[1] ?? '');
const form = useForm({ date: query.get('date') ?? new Date().toISOString().slice(0, 10), name: '', description: '', status: 'active' });
const submit = () => form.post(route('academic-calendar.holidays.store'));
</script>

<template>
    <Head title="Tambah Hari Libur" />
    <AuthenticatedLayout>
        <template #header>
            <p class="page-kicker">Kalender akademik</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Tambah Hari Libur</h1>
        </template>

        <form class="app-card max-w-3xl space-y-5 p-5" @submit.prevent="submit">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Data hari libur</h2>
                <p class="mt-1 text-sm text-slate-500">Tanggal aktif tidak dihitung Alpha dan QR scanner akan menolak absensi.</p>
            </div>
            <div class="grid gap-4 md:grid-cols-2">
                <label class="text-sm font-semibold text-slate-700">Tanggal<input v-model="form.date" type="date" class="app-input mt-2 w-full" /><p class="mt-1 text-sm text-red-600">{{ form.errors.date }}</p></label>
                <label class="text-sm font-semibold text-slate-700">Status<select v-model="form.status" class="app-input mt-2 w-full"><option value="active">Aktif</option><option value="inactive">Nonaktif</option></select><p class="mt-1 text-sm text-red-600">{{ form.errors.status }}</p></label>
                <label class="text-sm font-semibold text-slate-700 md:col-span-2">Nama<input v-model="form.name" class="app-input mt-2 w-full" placeholder="Libur nasional / kegiatan sekolah" /><p class="mt-1 text-sm text-red-600">{{ form.errors.name }}</p></label>
                <label class="text-sm font-semibold text-slate-700 md:col-span-2">Deskripsi<textarea v-model="form.description" class="app-input mt-2 min-h-28 w-full" placeholder="Catatan opsional"></textarea><p class="mt-1 text-sm text-red-600">{{ form.errors.description }}</p></label>
            </div>
            <div class="flex flex-wrap gap-2 border-t border-slate-100 pt-5 dark:border-slate-800">
                <button class="app-button-primary gap-2" :disabled="form.processing"><Icon name="save" class="h-4 w-4" />Simpan</button>
                <Link :href="route('academic-calendar.holidays.index')" class="app-button-secondary gap-2"><Icon name="arrow-left" class="h-4 w-4" />Kembali</Link>
            </div>
        </form>
    </AuthenticatedLayout>
</template>
