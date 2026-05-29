<script setup lang="ts">
import Icon from '@/Components/App/Icon.vue';
import Pagination from '@/Components/App/Pagination.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useDebouncedSearch } from '@/lib/useDebouncedSearch';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps<{ teachers: any; filters: { search?: string } }>();
const search = ref(props.filters.search ?? '');
const apply = () => router.get(route('teachers.index'), { search: search.value }, { preserveState: true, preserveScroll: true, replace: true });
useDebouncedSearch(search, apply);
const statusLabel = (value: string) => value === 'active' ? 'Aktif' : 'Nonaktif';
const openDetail = (teacher: any) => router.visit(route('teachers.edit', teacher.id));
</script>

<template>
    <Head title="Guru" />
    <AuthenticatedLayout>
        <template #header><p class="page-kicker">Master data</p><h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Data Guru</h1></template>
        <div class="space-y-5">
            <section class="app-card p-5"><div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end"><div><h2 class="text-lg font-bold text-slate-900">Kelola guru</h2><p class="mt-1 text-sm text-slate-500">Cari guru berdasarkan nama, NIP, atau jabatan.</p></div><Link :href="route('teachers.create')" class="app-button-primary gap-2"><Icon name="plus" class="h-4 w-4" />Tambah Guru</Link></div><div class="mt-5 flex flex-col gap-3 sm:flex-row"><input v-model="search" @keyup.enter="apply" class="app-input flex-1" placeholder="Cari guru" /><button type="button" class="app-button-secondary gap-2" @click="apply"><Icon name="search" class="h-4 w-4" />Terapkan</button></div></section>
            <section class="app-card overflow-hidden"><div class="space-y-3 p-4 md:hidden"><div v-for="teacher in teachers.data" :key="teacher.id" role="button" tabindex="0" class="mobile-list-card cursor-pointer transition hover:border-[#FF5A1E]/40 hover:shadow-md" @click="openDetail(teacher)" @keydown.enter.prevent="openDetail(teacher)" @keydown.space.prevent="openDetail(teacher)"><div class="flex items-start justify-between gap-3"><div class="min-w-0"><p class="font-bold text-slate-900">{{ teacher.full_name }}</p><p class="mt-1 text-sm text-slate-500">{{ teacher.position }}</p></div><span class="app-badge shrink-0" :class="teacher.status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600'">{{ statusLabel(teacher.status) }}</span></div><div class="mt-4 border-t border-slate-100 pt-3 text-sm text-slate-500">NIP: <span class="font-semibold text-slate-700">{{ teacher.nip ?? '-' }}</span></div></div><div v-if="!teachers.data.length" class="py-8 text-center text-sm text-slate-500">Data guru belum ditemukan.</div></div><div class="hidden overflow-x-auto md:block"><table class="app-table"><thead><tr><th>Nama</th><th>NIP</th><th>Jabatan</th><th>Status</th></tr></thead><tbody><tr v-for="teacher in teachers.data" :key="teacher.id" role="button" tabindex="0" class="cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#FF5A1E]" @click="openDetail(teacher)" @keydown.enter.prevent="openDetail(teacher)" @keydown.space.prevent="openDetail(teacher)"><td class="font-semibold text-slate-900">{{ teacher.full_name }}</td><td>{{ teacher.nip ?? '-' }}</td><td>{{ teacher.position }}</td><td><span class="app-badge" :class="teacher.status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600'">{{ statusLabel(teacher.status) }}</span></td></tr><tr v-if="!teachers.data.length"><td colspan="4" class="py-8 text-center text-slate-500">Data guru belum ditemukan.</td></tr></tbody></table></div></section>
            <Pagination :links="teachers.links" />
        </div>
    </AuthenticatedLayout>
</template>
