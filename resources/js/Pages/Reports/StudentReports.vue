<script setup lang="ts">
import Icon from '@/Components/App/Icon.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps<{
    students: Array<{ id: string; nis: string; nisn: string | null; full_name: string; class_name: string | null }>;
    classes: Array<{ id: string; display_name: string }>;
    filters: { search: string; class_id: string };
}>();

const search = ref(props.filters.search ?? '');
const classId = ref(props.filters.class_id ?? '');
const selectedStudentId = ref('');

const apply = () => router.get(route('reports.students.index'), { search: search.value, class_id: classId.value }, { preserveState: true, preserveScroll: true, replace: true });
const openSelected = () => {
    if (selectedStudentId.value) {
        router.visit(route('reports.students.show', selectedStudentId.value));
    }
};
</script>

<template>
    <Head title="Laporan Murid" />

    <AuthenticatedLayout>
        <template #header>
            <p class="page-kicker">Laporan sekolah</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Laporan Murid</h1>
        </template>

        <div class="space-y-5">
            <section class="app-card p-5">
                <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Pilih murid</h2>
                        <p class="mt-1 text-sm text-slate-500">Admin melihat semua murid. Wali kelas hanya melihat murid di kelas ampuannya.</p>
                    </div>
                    <button type="button" class="app-button-primary gap-2 disabled:opacity-50" :disabled="!selectedStudentId" @click="openSelected">
                        <Icon name="file-text" class="h-4 w-4" />Buka laporan
                    </button>
                </div>

                <div class="mt-5 grid gap-3 lg:grid-cols-[1fr_240px_auto]">
                    <input v-model="search" class="app-input" placeholder="Cari nama/NIS/NISN" @keyup.enter="apply" />
                    <select v-model="classId" class="app-input">
                        <option value="">Semua kelas</option>
                        <option v-for="item in classes" :key="item.id" :value="item.id">{{ item.display_name }}</option>
                    </select>
                    <button type="button" class="app-button-secondary gap-2" @click="apply"><Icon name="search" class="h-4 w-4" />Terapkan</button>
                </div>

                <label class="mt-5 block text-sm font-semibold text-slate-700">
                    Murid
                    <select v-model="selectedStudentId" class="app-input mt-2 w-full">
                        <option value="">Pilih murid dari hasil filter</option>
                        <option v-for="student in students" :key="student.id" :value="student.id">{{ student.full_name }} · {{ student.nis }} · {{ student.class_name ?? 'Tanpa kelas' }}</option>
                    </select>
                </label>
            </section>

            <section class="app-card overflow-hidden">
                <div class="border-b border-slate-100 px-5 py-4">
                    <h2 class="font-bold text-slate-900">Hasil pencarian</h2>
                </div>
                <div v-if="students.length" class="overflow-x-auto">
                    <table class="app-table">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>NIS</th>
                                <th>NISN</th>
                                <th>Kelas</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="student in students" :key="student.id">
                                <td class="font-semibold text-slate-900">{{ student.full_name }}</td>
                                <td>{{ student.nis }}</td>
                                <td>{{ student.nisn ?? '-' }}</td>
                                <td>{{ student.class_name ?? '-' }}</td>
                                <td class="text-right"><button type="button" class="app-button-secondary" @click="router.visit(route('reports.students.show', student.id))">Detail</button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <p v-else class="p-6 text-center text-sm text-slate-500">Tidak ada murid dalam cakupan akses ini.</p>
            </section>
        </div>
    </AuthenticatedLayout>
</template>
