<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { formatDateRange } from '@/lib/datetime';
import { useDebouncedSearch } from '@/lib/useDebouncedSearch';
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';
const props = defineProps<{ statuses: any[]; rows: any[]; filters: { from: string; to: string } }>();
const from = ref(props.filters.from);
const to = ref(props.filters.to);
const apply = () => router.get(route('attendance.teachers.recap'), { from: from.value, to: to.value }, { preserveState: true, preserveScroll: true, replace: true });
useDebouncedSearch([from, to], apply);
</script>
<template><Head title="Rekap Absensi Guru" /><AuthenticatedLayout><template #header><h1 class="text-xl font-semibold text-gray-900">Rekap Absensi Guru</h1></template><div class="space-y-4"><div class="flex flex-wrap items-end gap-3 rounded bg-white p-4 shadow"><label class="text-sm">Dari<br><input v-model="from" type="date" class="mt-1 rounded border-gray-300" /></label><label class="text-sm">Sampai<br><input v-model="to" type="date" class="mt-1 rounded border-gray-300" /></label><button @click="apply" class="rounded border px-4 py-2 text-sm">Tampilkan</button></div><div class="overflow-hidden rounded bg-white shadow"><div class="border-b px-4 py-3 text-sm text-gray-500">Periode: {{ formatDateRange(from, to) }}</div><table class="min-w-full divide-y divide-gray-200 text-sm"><thead class="bg-gray-50"><tr><th class="px-4 py-3 text-left">Guru</th><th class="px-4 py-3 text-left">NIP</th><th class="px-4 py-3 text-left">Status</th><th class="px-4 py-3 text-left">Total</th></tr></thead><tbody class="divide-y divide-gray-200"><tr v-for="row in rows" :key="`${row.teacher_id}-${row.attendance_status_id}`"><td class="px-4 py-3">{{ row.teacher?.full_name }}</td><td class="px-4 py-3">{{ row.teacher?.nip ?? '-' }}</td><td class="px-4 py-3">{{ row.status?.code }} - {{ row.status?.name }}</td><td class="px-4 py-3">{{ row.total }}</td></tr></tbody></table></div></div></AuthenticatedLayout></template>
