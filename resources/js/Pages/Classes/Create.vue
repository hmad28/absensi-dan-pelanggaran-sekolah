<script setup lang="ts">
import Icon from '@/Components/App/Icon.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps<{ academicLevels: Array<{ id: string; name: string; numeric_value: number }>; teachers: Array<{ id: string; full_name: string }> }>();
const form = useForm({ name: '', academic_level_id: '', homeroom_teacher_id: '', status: 'active', sort_order: 0 });
</script>

<template>
    <Head title="Tambah Kelas" />
    <AuthenticatedLayout>
        <template #header><p class="page-kicker">Master data</p><h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Tambah Kelas</h1></template>
        <form class="app-card max-w-3xl space-y-5 p-6" @submit.prevent="form.post(route('classes.store'))">
            <div><h2 class="text-lg font-bold text-slate-900">Informasi kelas</h2><p class="mt-1 text-sm text-slate-500">Atur tingkat, nama ruang/kelompok, wali kelas, dan urutan tampil.</p></div>
            <div class="grid gap-4 sm:grid-cols-2"><div><label class="block text-sm font-semibold text-slate-700">Tingkat</label><select v-model="form.academic_level_id" class="app-input mt-2 w-full"><option value="">Pilih tingkat</option><option v-for="level in academicLevels" :key="level.id" :value="level.id">{{ level.name }}</option></select><p class="mt-1 text-sm text-rose-600">{{ form.errors.academic_level_id }}</p></div><div><label class="block text-sm font-semibold text-slate-700">Nama Ruang/Kelompok</label><input v-model="form.name" class="app-input mt-2 w-full" placeholder="A, B, Abu Bakar" /><p class="mt-1 text-sm text-rose-600">{{ form.errors.name }}</p></div></div>
            <div class="grid gap-4 sm:grid-cols-2"><div><label class="block text-sm font-semibold text-slate-700">Wali Kelas</label><select v-model="form.homeroom_teacher_id" class="app-input mt-2 w-full"><option value="">-</option><option v-for="teacher in teachers" :key="teacher.id" :value="teacher.id">{{ teacher.full_name }}</option></select></div><div><label class="block text-sm font-semibold text-slate-700">Urutan</label><input v-model="form.sort_order" type="number" class="app-input mt-2 w-full" /></div></div>
            <div><label class="block text-sm font-semibold text-slate-700">Status</label><select v-model="form.status" class="app-input mt-2 w-full"><option value="active">Aktif</option><option value="inactive">Nonaktif</option></select></div>
            <div class="flex flex-wrap gap-2 border-t border-slate-100 pt-5"><button class="app-button-primary gap-2" :disabled="form.processing"><Icon name="save" class="h-4 w-4" />Simpan</button><Link :href="route('classes.index')" class="app-button-secondary gap-2"><Icon name="arrow-left" class="h-4 w-4" />Batal</Link></div>
        </form>
    </AuthenticatedLayout>
</template>
