<script setup lang="ts">
import Icon from '@/Components/App/Icon.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
const props = defineProps<{ teacher: any }>();
const form = useForm({ nip: props.teacher.nip ?? '', full_name: props.teacher.full_name, position: props.teacher.position, phone: props.teacher.phone ?? '', status: props.teacher.status, can_input_teacher_attendance: props.teacher.can_input_teacher_attendance });
const destroy = () => { if (confirm('Hapus guru ini?')) router.delete(route('teachers.destroy', props.teacher.id)); };
const statusLabel = (value: string) => value === 'active' ? 'Aktif' : 'Nonaktif';
</script>

<template>
    <Head title="Detail Guru" />
    <AuthenticatedLayout>
        <template #header><p class="page-kicker">Detail master data</p><h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Detail Guru</h1></template>
        <div class="space-y-5">
            <section class="app-card p-5"><div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-start"><div><p class="page-kicker">Guru</p><h2 class="mt-1 text-2xl font-bold text-slate-900">{{ teacher.full_name }}</h2><p class="mt-1 text-sm text-slate-500">{{ teacher.position ?? '-' }} · NIP {{ teacher.nip ?? '-' }}</p></div><div class="flex flex-wrap gap-2"><span class="app-badge" :class="teacher.status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600'">{{ statusLabel(teacher.status) }}</span><span class="app-badge bg-indigo-50 text-indigo-700">{{ teacher.can_input_teacher_attendance ? 'Bisa input absensi' : 'Tidak input absensi' }}</span></div></div></section>
            <form class="app-card space-y-5 p-5" @submit.prevent="form.put(route('teachers.update', teacher.id))">
                <div><h2 class="text-lg font-bold text-slate-900">Data guru</h2><p class="mt-1 text-sm text-slate-500">Ubah data lalu simpan jika ada perubahan.</p></div>
                <div class="grid gap-4 md:grid-cols-2"><label class="text-sm font-semibold text-slate-700">Nama Lengkap<input v-model="form.full_name" class="app-input mt-2 w-full" /></label><label class="text-sm font-semibold text-slate-700">NIP<input v-model="form.nip" class="app-input mt-2 w-full" /></label><label class="text-sm font-semibold text-slate-700">Jabatan<input v-model="form.position" class="app-input mt-2 w-full" /></label><label class="text-sm font-semibold text-slate-700">Telepon<input v-model="form.phone" class="app-input mt-2 w-full" /></label><label class="text-sm font-semibold text-slate-700">Status<select v-model="form.status" class="app-input mt-2 w-full"><option value="active">Aktif</option><option value="inactive">Nonaktif</option></select></label><label class="flex items-center gap-2 rounded-2xl border border-slate-200 p-4 text-sm font-semibold text-slate-700"><input v-model="form.can_input_teacher_attendance" type="checkbox" class="rounded border-slate-300 text-[#FF5A1E] focus:ring-[#FF5A1E]" /> Bisa input absensi guru</label></div>
                <div class="flex flex-wrap gap-2 border-t border-slate-100 pt-5"><button class="app-button-primary gap-2" :disabled="form.processing"><Icon name="save" class="h-4 w-4" />Simpan</button><button type="button" class="app-button-danger gap-2" @click="destroy"><Icon name="trash" class="h-4 w-4" />Remove</button><Link :href="route('teachers.index')" class="app-button-secondary gap-2"><Icon name="arrow-left" class="h-4 w-4" />Kembali</Link></div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
