<script setup lang="ts">
import Icon from '@/Components/App/Icon.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
const form = useForm({ nip: '', full_name: '', position: '', phone: '', status: 'active', can_input_teacher_attendance: false });
</script>
<template>
    <Head title="Tambah Guru" />
    <AuthenticatedLayout>
        <template #header><p class="page-kicker">Master data</p><h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Tambah Guru</h1></template>
        <form class="app-card max-w-3xl space-y-5 p-6" @submit.prevent="form.post(route('teachers.store'))">
            <div><h2 class="text-lg font-bold text-slate-900">Identitas guru</h2><p class="mt-1 text-sm text-slate-500">Data guru dipakai untuk absensi guru dan wali kelas.</p></div>
            <div><label class="block text-sm font-semibold text-slate-700">Nama Lengkap</label><input v-model="form.full_name" class="app-input mt-2 w-full" /><p class="mt-1 text-sm text-rose-600">{{ form.errors.full_name }}</p></div>
            <div class="grid gap-4 sm:grid-cols-2"><div><label class="block text-sm font-semibold text-slate-700">NIP</label><input v-model="form.nip" class="app-input mt-2 w-full" /></div><div><label class="block text-sm font-semibold text-slate-700">Jabatan</label><input v-model="form.position" class="app-input mt-2 w-full" /></div></div>
            <div class="grid gap-4 sm:grid-cols-2"><div><label class="block text-sm font-semibold text-slate-700">Telepon</label><input v-model="form.phone" class="app-input mt-2 w-full" /></div><div><label class="block text-sm font-semibold text-slate-700">Status</label><select v-model="form.status" class="app-input mt-2 w-full"><option value="active">Aktif</option><option value="inactive">Nonaktif</option></select></div></div>
            <label class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm font-semibold text-slate-700"><input v-model="form.can_input_teacher_attendance" type="checkbox" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500" /> Bisa input absensi guru</label>
            <div class="flex flex-wrap gap-2 border-t border-slate-100 pt-5"><button class="app-button-primary gap-2" :disabled="form.processing"><Icon name="save" class="h-4 w-4" />Simpan</button><Link :href="route('teachers.index')" class="app-button-secondary gap-2"><Icon name="arrow-left" class="h-4 w-4" />Batal</Link></div>
        </form>
    </AuthenticatedLayout>
</template>
