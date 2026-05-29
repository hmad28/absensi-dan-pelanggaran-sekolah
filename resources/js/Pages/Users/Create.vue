<script setup lang="ts">
import Icon from '@/Components/App/Icon.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

type StudentOption = { id: string; nis: string; full_name: string; school_class?: { display_name?: string } };

defineProps<{
    teachers: Array<{ id: string; full_name: string }>;
    students: StudentOption[];
    roles: Array<{ name: string }>;
}>();

const form = useForm({
    name: '',
    email: '',
    password: '',
    teacher_id: '',
    status: 'active',
    role: 'guru-kelas',
    guardian_student_ids: [] as string[],
});
</script>

<template>
    <Head title="Tambah User" />

    <AuthenticatedLayout>
        <template #header>
            <p class="page-kicker">Akses sistem</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Tambah User</h1>
        </template>

        <form class="app-card max-w-3xl space-y-5 p-5" @submit.prevent="form.post(route('users.store'))">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Data user</h2>
                <p class="mt-1 text-sm text-slate-500">Buat akun staf atau wali murid.</p>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <label class="text-sm font-semibold text-slate-700">Nama<input v-model="form.name" class="app-input mt-2 w-full" /></label>
                <label class="text-sm font-semibold text-slate-700">Email<input v-model="form.email" type="email" class="app-input mt-2 w-full" /></label>
                <label class="text-sm font-semibold text-slate-700">Password<input v-model="form.password" type="password" class="app-input mt-2 w-full" /></label>
                <label class="text-sm font-semibold text-slate-700">Guru Terkait<select v-model="form.teacher_id" class="app-input mt-2 w-full" :disabled="form.role === 'wali-murid'"><option value="">-</option><option v-for="teacher in teachers" :key="teacher.id" :value="teacher.id">{{ teacher.full_name }}</option></select></label>
                <label class="text-sm font-semibold text-slate-700">Role<select v-model="form.role" class="app-input mt-2 w-full"><option v-for="role in roles" :key="role.name" :value="role.name">{{ role.name }}</option></select></label>
                <label class="text-sm font-semibold text-slate-700">Status<select v-model="form.status" class="app-input mt-2 w-full"><option value="active">Aktif</option><option value="inactive">Nonaktif</option></select></label>
            </div>

            <section v-if="form.role === 'wali-murid'" class="rounded-3xl border border-orange-100 bg-orange-50/50 p-4">
                <h3 class="font-bold text-slate-900">Anak terhubung</h3>
                <p class="mt-1 text-sm text-slate-500">Pilih siswa yang boleh dilihat oleh akun wali murid ini.</p>
                <div class="mt-4 grid gap-2 md:grid-cols-2">
                    <label v-for="student in students" :key="student.id" class="flex items-start gap-3 rounded-2xl bg-white p-3 text-sm shadow-sm">
                        <input v-model="form.guardian_student_ids" type="checkbox" :value="student.id" class="mt-1 rounded border-slate-300 text-[#FF5A1E] focus:ring-[#FF5A1E]" />
                        <span>
                            <span class="block font-semibold text-slate-900">{{ student.full_name }}</span>
                            <span class="text-slate-500">{{ student.nis }} · {{ student.school_class?.display_name ?? '-' }}</span>
                        </span>
                    </label>
                </div>
            </section>

            <div class="flex flex-wrap gap-2 border-t border-slate-100 pt-5">
                <button class="app-button-primary gap-2" :disabled="form.processing"><Icon name="save" class="h-4 w-4" />Simpan</button>
                <Link :href="route('users.index')" class="app-button-secondary gap-2"><Icon name="arrow-left" class="h-4 w-4" />Batal</Link>
            </div>
        </form>
    </AuthenticatedLayout>
</template>
