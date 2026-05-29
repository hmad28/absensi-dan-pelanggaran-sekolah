<script setup lang="ts">
import Icon from '@/Components/App/Icon.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';

const props = defineProps<{ student: any; classes: Array<{ id: string; display_name: string }> }>();
const form = useForm({ nis: props.student.nis, nisn: props.student.nisn ?? '', full_name: props.student.full_name, class_id: props.student.class_id, gender: props.student.gender, guardian_name: props.student.guardian_name ?? '', guardian_phone: props.student.guardian_phone ?? '', address: props.student.address ?? '', status: props.student.status });
const destroy = () => { if (confirm('Hapus siswa ini?')) router.delete(route('students.destroy', props.student.id)); };
const statusLabel = (value: string) => value === 'active' ? 'Aktif' : 'Nonaktif';
const genderLabel = (value: string) => value === 'male' ? 'Laki-laki' : value === 'female' ? 'Perempuan' : '-';
</script>

<template>
    <Head title="Detail Siswa" />
    <AuthenticatedLayout>
        <template #header><p class="page-kicker">Detail master data</p><h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Detail Siswa</h1></template>
        <div class="space-y-5">
            <section class="app-card p-5"><div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-start"><div><p class="page-kicker">Siswa</p><h2 class="mt-1 text-2xl font-bold text-slate-900">{{ student.full_name }}</h2><p class="mt-1 text-sm text-slate-500">{{ student.school_class?.display_name ?? 'Tanpa kelas' }} · NIS {{ student.nis }}</p></div><div class="flex flex-wrap gap-2"><Link :href="route('students.qr-token', student.id)" class="app-button-secondary gap-2"><Icon name="qr-code" class="h-4 w-4" />{{ student.has_qr_token ? 'Lihat QR Siswa' : 'Generate QR Siswa' }}</Link><span class="app-badge" :class="student.status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600'">{{ statusLabel(student.status) }}</span><span class="app-badge bg-indigo-50 text-indigo-700">{{ genderLabel(student.gender) }}</span></div></div></section>
            <form class="app-card space-y-5 p-5" @submit.prevent="form.put(route('students.update', student.id))">
                <div><h2 class="text-lg font-bold text-slate-900">Data siswa</h2><p class="mt-1 text-sm text-slate-500">Ubah data lalu simpan jika ada perubahan. QR siswa dipakai guru untuk scan absensi dari HP/browser.</p></div>
                <div class="grid gap-4 md:grid-cols-2"><label class="text-sm font-semibold text-slate-700">Nama Lengkap<input v-model="form.full_name" class="app-input mt-2 w-full" /></label><label class="text-sm font-semibold text-slate-700">Kelas<select v-model="form.class_id" class="app-input mt-2 w-full"><option v-for="item in classes" :key="item.id" :value="item.id">{{ item.display_name }}</option></select></label><label class="text-sm font-semibold text-slate-700">NIS<input v-model="form.nis" class="app-input mt-2 w-full" /></label><label class="text-sm font-semibold text-slate-700">NISN<input v-model="form.nisn" class="app-input mt-2 w-full" /></label><label class="text-sm font-semibold text-slate-700">Jenis Kelamin<select v-model="form.gender" class="app-input mt-2 w-full"><option value="male">Laki-laki</option><option value="female">Perempuan</option></select></label><label class="text-sm font-semibold text-slate-700">Status<select v-model="form.status" class="app-input mt-2 w-full"><option value="active">Aktif</option><option value="inactive">Nonaktif</option></select></label><label class="text-sm font-semibold text-slate-700">Nama Wali<input v-model="form.guardian_name" class="app-input mt-2 w-full" /></label><label class="text-sm font-semibold text-slate-700">No HP Wali<input v-model="form.guardian_phone" class="app-input mt-2 w-full" /></label><label class="text-sm font-semibold text-slate-700 md:col-span-2">Alamat<textarea v-model="form.address" class="app-input mt-2 min-h-28 w-full" /></label></div>
                <div class="flex flex-wrap gap-2 border-t border-slate-100 pt-5"><button class="app-button-primary gap-2" :disabled="form.processing"><Icon name="save" class="h-4 w-4" />Simpan</button><button type="button" class="app-button-danger gap-2" @click="destroy"><Icon name="trash" class="h-4 w-4" />Remove</button><Link :href="route('students.index')" class="app-button-secondary gap-2"><Icon name="arrow-left" class="h-4 w-4" />Kembali</Link></div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
