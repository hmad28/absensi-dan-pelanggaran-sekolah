<script setup lang="ts">
import Icon from '@/Components/App/Icon.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { formatDate } from '@/lib/datetime';
import { Head, Link, router, useForm } from '@inertiajs/vue3';

const props = defineProps<{ holiday: any }>();
const form = useForm({ date: String(props.holiday.date).slice(0, 10), name: props.holiday.name, description: props.holiday.description ?? '', status: props.holiday.status });
const submit = () => form.put(route('academic-calendar.holidays.update', props.holiday.id));
const destroy = () => { if (confirm('Hapus hari libur ini?')) router.delete(route('academic-calendar.holidays.destroy', props.holiday.id)); };
</script>

<template>
    <Head title="Detail Hari Libur" />
    <AuthenticatedLayout>
        <template #header>
            <p class="page-kicker">Kalender akademik</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Detail Hari Libur</h1>
        </template>

        <div class="space-y-5">
            <section class="app-card p-5">
                <p class="page-kicker">{{ formatDate(holiday.date) }}</p>
                <h2 class="mt-1 text-2xl font-bold text-slate-900">{{ holiday.name }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ holiday.status === 'active' ? 'Aktif dipakai untuk aturan absensi.' : 'Nonaktif, tidak mempengaruhi absensi.' }}</p>
            </section>

            <form class="app-card space-y-5 p-5" @submit.prevent="submit">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Ubah hari libur</h2>
                    <p class="mt-1 text-sm text-slate-500">Nonaktifkan kalau tanggal ini tidak lagi perlu dianggap libur.</p>
                </div>
                <div class="grid gap-4 md:grid-cols-2">
                    <label class="text-sm font-semibold text-slate-700">Tanggal<input v-model="form.date" type="date" class="app-input mt-2 w-full" /><p class="mt-1 text-sm text-red-600">{{ form.errors.date }}</p></label>
                    <label class="text-sm font-semibold text-slate-700">Status<select v-model="form.status" class="app-input mt-2 w-full"><option value="active">Aktif</option><option value="inactive">Nonaktif</option></select><p class="mt-1 text-sm text-red-600">{{ form.errors.status }}</p></label>
                    <label class="text-sm font-semibold text-slate-700 md:col-span-2">Nama<input v-model="form.name" class="app-input mt-2 w-full" /><p class="mt-1 text-sm text-red-600">{{ form.errors.name }}</p></label>
                    <label class="text-sm font-semibold text-slate-700 md:col-span-2">Deskripsi<textarea v-model="form.description" class="app-input mt-2 min-h-28 w-full"></textarea><p class="mt-1 text-sm text-red-600">{{ form.errors.description }}</p></label>
                </div>
                <div class="flex flex-wrap gap-2 border-t border-slate-100 pt-5 dark:border-slate-800">
                    <button class="app-button-primary gap-2" :disabled="form.processing"><Icon name="save" class="h-4 w-4" />Simpan</button>
                    <button type="button" class="app-button-danger gap-2" @click="destroy"><Icon name="trash" class="h-4 w-4" />Remove</button>
                    <Link :href="route('academic-calendar.holidays.index')" class="app-button-secondary gap-2"><Icon name="arrow-left" class="h-4 w-4" />Kembali</Link>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
