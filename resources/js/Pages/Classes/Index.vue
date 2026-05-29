<script setup lang="ts">
import Icon from '@/Components/App/Icon.vue';
import Pagination from '@/Components/App/Pagination.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useDebouncedSearch } from '@/lib/useDebouncedSearch';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps<{ classes: any; filters: { search?: string } }>();
const search = ref(props.filters.search ?? '');
const apply = () => router.get(route('classes.index'), { search: search.value }, { preserveState: true, preserveScroll: true, replace: true });
useDebouncedSearch(search, apply);
const openDetail = (item: any) => router.visit(route('classes.edit', item.id));
</script>

<template>
    <Head title="Kelas" />
    <AuthenticatedLayout>
        <template #header><p class="page-kicker">Master data</p><h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Kelas</h1></template>
        <div class="space-y-5">
            <section class="app-card p-5"><div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end"><div><h2 class="text-lg font-bold text-slate-900">Kelola kelas</h2><p class="mt-1 text-sm text-slate-500">Atur tingkat, ruang/kelompok, wali kelas, dan jumlah siswa.</p></div><Link :href="route('classes.create')" class="app-button-primary gap-2"><Icon name="plus" class="h-4 w-4" />Tambah Kelas</Link></div><div class="mt-5 flex flex-col gap-3 sm:flex-row"><input v-model="search" @keyup.enter="apply" class="app-input flex-1" placeholder="Cari kelas" /><button type="button" class="app-button-secondary gap-2" @click="apply"><Icon name="search" class="h-4 w-4" />Terapkan</button></div></section>
            <section class="app-card overflow-hidden"><div class="space-y-3 p-4 md:hidden"><div v-for="item in classes.data" :key="item.id" role="button" tabindex="0" class="mobile-list-card cursor-pointer transition hover:border-[#FF5A1E]/40 hover:shadow-md" @click="openDetail(item)" @keydown.enter.prevent="openDetail(item)" @keydown.space.prevent="openDetail(item)"><div class="flex items-start justify-between gap-3"><div><p class="font-bold text-slate-900">{{ item.display_name }}</p><p class="mt-1 text-sm text-slate-500">{{ item.academic_level?.name ?? '-' }} · Ruang {{ item.name }}</p></div><span class="app-badge bg-indigo-50 text-indigo-700">{{ item.students_count }} siswa</span></div><div class="mt-4 border-t border-slate-100 pt-3 text-sm"><span class="text-slate-500">Wali: <span class="font-semibold text-slate-700">{{ item.homeroom_teacher?.full_name ?? '-' }}</span></span></div></div><div v-if="!classes.data.length" class="py-8 text-center text-sm text-slate-500">Data kelas belum ditemukan.</div></div><div class="hidden overflow-x-auto md:block"><table class="app-table"><thead><tr><th>Nama</th><th>Tingkat</th><th>Ruang</th><th>Wali Kelas</th><th>Siswa</th></tr></thead><tbody><tr v-for="item in classes.data" :key="item.id" role="button" tabindex="0" class="cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#FF5A1E]" @click="openDetail(item)" @keydown.enter.prevent="openDetail(item)" @keydown.space.prevent="openDetail(item)"><td class="font-semibold text-slate-900">{{ item.display_name }}</td><td>{{ item.academic_level?.name ?? '-' }}</td><td>{{ item.name }}</td><td>{{ item.homeroom_teacher?.full_name ?? '-' }}</td><td><span class="app-badge bg-indigo-50 text-indigo-700">{{ item.students_count }} siswa</span></td></tr><tr v-if="!classes.data.length"><td colspan="5" class="py-8 text-center text-slate-500">Data kelas belum ditemukan.</td></tr></tbody></table></div></section>
            <Pagination :links="classes.links" />
        </div>
    </AuthenticatedLayout>
</template>
