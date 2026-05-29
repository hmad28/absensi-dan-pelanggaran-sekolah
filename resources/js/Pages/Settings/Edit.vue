<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
const props = defineProps<{ setting: any }>();
const form = useForm({ school_name: props.setting.school_name, npsn: props.setting.npsn ?? '', address: props.setting.address ?? '', phone: props.setting.phone ?? '', email: props.setting.email ?? '', website: props.setting.website ?? '', principal_name: props.setting.principal_name ?? '', principal_nip: props.setting.principal_nip ?? '', letterhead_footer: props.setting.letterhead_footer ?? '', student_attendance_start_time: props.setting.student_attendance_start_time ?? '', student_attendance_late_after: props.setting.student_attendance_late_after ?? '', student_attendance_departure_time: props.setting.student_attendance_departure_time ?? '' });
</script>
<template>
    <Head title="Pengaturan Sekolah" />
    <AuthenticatedLayout>
        <template #header><p class="page-kicker">Identitas lembaga</p><h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Pengaturan Sekolah</h1></template>
        <form class="app-card max-w-4xl space-y-5 p-6" @submit.prevent="form.put(route('settings.update'))">
            <div><h2 class="text-lg font-bold text-slate-900">Profil sekolah</h2><p class="mt-1 text-sm text-slate-500">Data ini dipakai pada kop surat dan laporan PDF.</p></div>
            <div class="grid gap-4 sm:grid-cols-2"><div><label class="block text-sm font-semibold text-slate-700">Nama Sekolah</label><input v-model="form.school_name" class="app-input mt-2 w-full" /></div><div><label class="block text-sm font-semibold text-slate-700">NPSN</label><input v-model="form.npsn" class="app-input mt-2 w-full" /></div></div>
            <div><label class="block text-sm font-semibold text-slate-700">Alamat</label><textarea v-model="form.address" class="app-input mt-2 w-full" rows="3" /></div>
            <div class="grid gap-4 sm:grid-cols-3"><div><label class="block text-sm font-semibold text-slate-700">Telepon</label><input v-model="form.phone" class="app-input mt-2 w-full" /></div><div><label class="block text-sm font-semibold text-slate-700">Email</label><input v-model="form.email" class="app-input mt-2 w-full" /></div><div><label class="block text-sm font-semibold text-slate-700">Website</label><input v-model="form.website" class="app-input mt-2 w-full" /></div></div>
            <div class="grid gap-4 sm:grid-cols-2"><div><label class="block text-sm font-semibold text-slate-700">Kepala Sekolah</label><input v-model="form.principal_name" class="app-input mt-2 w-full" /></div><div><label class="block text-sm font-semibold text-slate-700">NIP Kepala Sekolah</label><input v-model="form.principal_nip" class="app-input mt-2 w-full" /></div></div>
            <div><label class="block text-sm font-semibold text-slate-700">Footer Kop Surat</label><textarea v-model="form.letterhead_footer" class="app-input mt-2 w-full" rows="3" /></div>
            <div class="rounded-3xl bg-slate-50 p-4"><h2 class="text-lg font-bold text-slate-900">Aturan waktu absensi siswa</h2><p class="mt-1 text-sm text-slate-500">Dipakai untuk QR datang/pulang dan penanda terlambat otomatis.</p><div class="mt-4 grid gap-4 sm:grid-cols-3"><div><label class="block text-sm font-semibold text-slate-700">Jam Mulai</label><input v-model="form.student_attendance_start_time" type="time" class="app-input mt-2 w-full" /></div><div><label class="block text-sm font-semibold text-slate-700">Batas Terlambat</label><input v-model="form.student_attendance_late_after" type="time" class="app-input mt-2 w-full" /></div><div><label class="block text-sm font-semibold text-slate-700">Jam Pulang</label><input v-model="form.student_attendance_departure_time" type="time" class="app-input mt-2 w-full" /></div></div></div>
            <div class="border-t border-slate-100 pt-5"><button class="app-button-primary" :disabled="form.processing">Simpan Pengaturan</button></div>
        </form>
    </AuthenticatedLayout>
</template>
