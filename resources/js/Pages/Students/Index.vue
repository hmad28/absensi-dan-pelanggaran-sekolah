<script setup lang="ts">
import Icon from '@/Components/App/Icon.vue';
import Pagination from '@/Components/App/Pagination.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useDebouncedSearch } from '@/lib/useDebouncedSearch';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps<{ students: any; classes: Array<{ id: string; display_name: string }>; filters: { search?: string; class_id?: string; status?: string }; canUpdateStudents: boolean }>();
const search = ref(props.filters.search ?? '');
const class_id = ref(props.filters.class_id ?? '');
const status = ref(props.filters.status ?? '');
const apply = () => router.get(route('students.index'), { search: search.value, class_id: class_id.value, status: status.value }, { preserveState: true, preserveScroll: true, replace: true });
useDebouncedSearch([search, class_id, status], apply);
const statusLabel = (value: string) => value === 'active' ? 'Aktif' : 'Nonaktif';
const openDetail = (student: any) => router.visit(route('students.show', student.id));
const openEdit = (event: Event, student: any) => {
    event.stopPropagation();
    router.visit(route('students.edit', student.id));
};
</script>

<template>
    <Head title="Siswa" />
    <AuthenticatedLayout>
        <template #header><p class="page-kicker">Master data</p><h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Data Siswa</h1></template>
        <div class="space-y-5">
            <section class="app-card p-5"><div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end"><div><h2 class="text-lg font-bold text-slate-900">Kelola siswa</h2><p class="mt-1 text-sm text-slate-500">Cari siswa berdasarkan NIS, NISN, nama, kelas, atau status.</p></div><div class="flex flex-wrap gap-2"><Link :href="route('students.import.create')" class="app-button-secondary gap-2"><Icon name="upload" class="h-4 w-4" />Import</Link><Link :href="route('students.create')" class="app-button-primary gap-2"><Icon name="plus" class="h-4 w-4" />Tambah Siswa</Link></div></div><div class="mt-5 grid gap-3 lg:grid-cols-[1fr_220px_180px_auto]"><input v-model="search" @keyup.enter="apply" class="app-input" placeholder="Cari NIS/NISN/nama" /><select v-model="class_id" class="app-input"><option value="">Semua kelas</option><option v-for="item in classes" :key="item.id" :value="item.id">{{ item.display_name }}</option></select><select v-model="status" class="app-input"><option value="">Semua status</option><option value="active">Aktif</option><option value="inactive">Nonaktif</option></select><button type="button" class="app-button-secondary gap-2" @click="apply"><Icon name="search" class="h-4 w-4" />Terapkan</button></div></section>
            <section class="app-card overflow-hidden"><div class="space-y-3 p-4 md:hidden"><div v-for="student in students.data" :key="student.id" role="button" tabindex="0" class="mobile-list-card cursor-pointer transition hover:border-[#FF5A1E]/40 hover:shadow-md" @click="openDetail(student)" @keydown.enter.prevent="openDetail(student)" @keydown.space.prevent="openDetail(student)"><div class="flex items-start justify-between gap-3"><div class="min-w-0"><p class="font-bold text-slate-900">{{ student.full_name }}</p><p class="mt-1 text-sm text-slate-500">{{ student.school_class?.display_name ?? 'Tanpa kelas' }}</p></div><span class="app-badge shrink-0" :class="student.status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600'">{{ statusLabel(student.status) }}</span></div><div class="mt-4 grid grid-cols-2 gap-3 border-t border-slate-100 pt-3 text-sm text-slate-500"><div>NIS<br /><span class="font-semibold text-slate-800">{{ student.nis }}</span></div><div>NISN<br /><span class="font-semibold text-slate-800">{{ student.nisn ?? '-' }}</span></div></div><button v-if="canUpdateStudents" type="button" class="app-button-secondary mt-4 w-full" @click="openEdit($event, student)">Edit data</button></div><div v-if="!students.data.length" class="py-8 text-center text-sm text-slate-500">Data siswa belum ditemukan.</div></div><div class="hidden overflow-x-auto md:block"><table class="app-table"><thead><tr><th>Nama</th><th>NIS</th><th>NISN</th><th>Kelas</th><th>Status</th><th></th></tr></thead><tbody><tr v-for="student in students.data" :key="student.id" role="button" tabindex="0" class="cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#FF5A1E]" @click="openDetail(student)" @keydown.enter.prevent="openDetail(student)" @keydown.space.prevent="openDetail(student)"><td class="font-semibold text-slate-900">{{ student.full_name }}</td><td>{{ student.nis }}</td><td>{{ student.nisn ?? '-' }}</td><td>{{ student.school_class?.display_name }}</td><td><span class="app-badge" :class="student.status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600'">{{ statusLabel(student.status) }}</span></td><td class="text-right"><button v-if="canUpdateStudents" type="button" class="app-button-secondary" @click="openEdit($event, student)">Edit</button></td></tr><tr v-if="!students.data.length"><td colspan="6" class="py-8 text-center text-slate-500">Data siswa belum ditemukan.</td></tr></tbody></table></div></section>
            <Pagination :links="students.links" />
        </div>
    </AuthenticatedLayout>
</template>
