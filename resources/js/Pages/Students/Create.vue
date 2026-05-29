<script setup lang="ts">
import Icon from '@/Components/App/Icon.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
defineProps<{ classes: Array<{ id: string; display_name: string }> }>();
const form = useForm({ nis: '', nisn: '', full_name: '', class_id: '', gender: 'male', guardian_name: '', guardian_phone: '', address: '', status: 'active' });
</script>
<template>
    <Head title="Tambah Siswa" />
    <AuthenticatedLayout>
        <template #header><p class="page-kicker">Master data</p><h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Tambah Siswa</h1></template>
        <form class="app-card max-w-3xl space-y-5 p-6" @submit.prevent="form.post(route('students.store'))">
            <div><h2 class="text-lg font-bold text-slate-900">Identitas siswa</h2><p class="mt-1 text-sm text-slate-500">Lengkapi data dasar siswa untuk absensi dan laporan.</p></div>
            <div><label class="block text-sm font-semibold text-slate-700">Nama Lengkap</label><input v-model="form.full_name" class="app-input mt-2 w-full" /></div>
            <div class="grid gap-4 sm:grid-cols-2"><div><label class="block text-sm font-semibold text-slate-700">NIS</label><input v-model="form.nis" class="app-input mt-2 w-full" /></div><div><label class="block text-sm font-semibold text-slate-700">NISN</label><input v-model="form.nisn" class="app-input mt-2 w-full" /></div></div>
            <div class="grid gap-4 sm:grid-cols-2"><div><label class="block text-sm font-semibold text-slate-700">Kelas</label><select v-model="form.class_id" class="app-input mt-2 w-full"><option value="">Pilih kelas</option><option v-for="item in classes" :key="item.id" :value="item.id">{{ item.display_name }}</option></select></div><div><label class="block text-sm font-semibold text-slate-700">Jenis Kelamin</label><select v-model="form.gender" class="app-input mt-2 w-full"><option value="male">Laki-laki</option><option value="female">Perempuan</option></select></div></div>
            <div class="grid gap-4 sm:grid-cols-2"><div><label class="block text-sm font-semibold text-slate-700">Nama Wali</label><input v-model="form.guardian_name" class="app-input mt-2 w-full" /></div><div><label class="block text-sm font-semibold text-slate-700">No HP Wali</label><input v-model="form.guardian_phone" class="app-input mt-2 w-full" /></div></div>
            <div><label class="block text-sm font-semibold text-slate-700">Alamat</label><textarea v-model="form.address" class="app-input mt-2 w-full" rows="4" /></div>
            <div class="flex flex-wrap gap-2 border-t border-slate-100 pt-5"><button class="app-button-primary gap-2" :disabled="form.processing"><Icon name="save" class="h-4 w-4" />Simpan</button><Link :href="route('students.index')" class="app-button-secondary gap-2"><Icon name="arrow-left" class="h-4 w-4" />Batal</Link></div>
        </form>
    </AuthenticatedLayout>
</template>
