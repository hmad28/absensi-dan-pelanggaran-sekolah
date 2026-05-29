<script setup lang="ts">
import Icon from '@/Components/App/Icon.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';

const props = defineProps<{ classItem: any; academicLevels: Array<{ id: string; name: string; numeric_value: number }>; teachers: Array<{ id: string; full_name: string }> }>();
const form = useForm({ name: props.classItem.name, academic_level_id: props.classItem.academic_level_id, homeroom_teacher_id: props.classItem.homeroom_teacher_id ?? '', status: props.classItem.status, sort_order: props.classItem.sort_order });
const destroy = () => { if (confirm('Hapus kelas ini?')) router.delete(route('classes.destroy', props.classItem.id)); };
const statusLabel = (value: string) => value === 'active' ? 'Aktif' : 'Nonaktif';
</script>

<template>
    <Head title="Detail Kelas" />
    <AuthenticatedLayout>
        <template #header><p class="page-kicker">Detail master data</p><h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Detail Kelas</h1></template>
        <div class="space-y-5">
            <section class="app-card p-5"><div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-start"><div><p class="page-kicker">Kelas</p><h2 class="mt-1 text-2xl font-bold text-slate-900">{{ classItem.display_name }}</h2><p class="mt-1 text-sm text-slate-500">{{ classItem.academic_level?.name ?? '-' }} · Ruang {{ classItem.name }} · Wali {{ classItem.homeroom_teacher?.full_name ?? '-' }}</p></div><div class="flex flex-wrap gap-2"><span class="app-badge" :class="classItem.status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600'">{{ statusLabel(classItem.status) }}</span><span class="app-badge bg-indigo-50 text-indigo-700">Urutan {{ classItem.sort_order }}</span></div></div></section>
            <form class="app-card space-y-5 p-5" @submit.prevent="form.put(route('classes.update', classItem.id))">
                <div><h2 class="text-lg font-bold text-slate-900">Data kelas</h2><p class="mt-1 text-sm text-slate-500">Ubah data lalu simpan jika ada perubahan.</p></div>
                <div class="grid gap-4 md:grid-cols-2"><label class="text-sm font-semibold text-slate-700">Tingkat<select v-model="form.academic_level_id" class="app-input mt-2 w-full"><option value="">Pilih tingkat</option><option v-for="level in academicLevels" :key="level.id" :value="level.id">{{ level.name }}</option></select><p class="mt-1 text-sm text-red-600">{{ form.errors.academic_level_id }}</p></label><label class="text-sm font-semibold text-slate-700">Nama Ruang/Kelompok<input v-model="form.name" class="app-input mt-2 w-full" placeholder="A, B, Abu Bakar" /><p class="mt-1 text-sm text-red-600">{{ form.errors.name }}</p></label><label class="text-sm font-semibold text-slate-700">Wali Kelas<select v-model="form.homeroom_teacher_id" class="app-input mt-2 w-full"><option value="">-</option><option v-for="teacher in teachers" :key="teacher.id" :value="teacher.id">{{ teacher.full_name }}</option></select></label><label class="text-sm font-semibold text-slate-700">Status<select v-model="form.status" class="app-input mt-2 w-full"><option value="active">Aktif</option><option value="inactive">Nonaktif</option></select></label><label class="text-sm font-semibold text-slate-700">Urutan<input v-model="form.sort_order" type="number" class="app-input mt-2 w-full" /></label></div>
                <div class="flex flex-wrap gap-2 border-t border-slate-100 pt-5"><button class="app-button-primary gap-2" :disabled="form.processing"><Icon name="save" class="h-4 w-4" />Simpan</button><button type="button" class="app-button-danger gap-2" @click="destroy"><Icon name="trash" class="h-4 w-4" />Remove</button><Link :href="route('classes.index')" class="app-button-secondary gap-2"><Icon name="arrow-left" class="h-4 w-4" />Kembali</Link></div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
