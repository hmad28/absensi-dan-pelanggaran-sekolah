<script setup lang="ts">
import Icon from '@/Components/App/Icon.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';

type StudentOption = { id: string; nis: string; full_name: string; school_class?: { display_name?: string } };

const props = defineProps<{
    userItem: any;
    teachers: Array<{ id: string; full_name: string }>;
    students: StudentOption[];
    roles: Array<{ name: string }>;
}>();

const form = useForm({
    name: props.userItem.name,
    email: props.userItem.email,
    password: '',
    teacher_id: props.userItem.teacher_id ?? '',
    status: props.userItem.status,
    role: props.userItem.role,
    guardian_student_ids: props.userItem.guardian_student_ids ?? [],
});

const destroy = () => {
    if (confirm('Hapus user ini?')) router.delete(route('users.destroy', props.userItem.id));
};
const statusLabel = (value: string) => (value === 'active' ? 'Aktif' : 'Nonaktif');
const teacherName = (id: string | null) => props.teachers.find((teacher) => teacher.id === id)?.full_name ?? '-';
</script>

<template>
    <Head title="Detail User" />

    <AuthenticatedLayout>
        <template #header>
            <p class="page-kicker">Detail akses sistem</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Detail User</h1>
        </template>

        <div class="space-y-5">
            <section class="app-card p-5">
                <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-start">
                    <div>
                        <p class="page-kicker">User</p>
                        <h2 class="mt-1 text-2xl font-bold text-slate-900">{{ userItem.name }}</h2>
                        <p class="mt-1 text-sm text-slate-500">{{ userItem.email }}</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <span class="app-badge" :class="userItem.status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600'">{{ statusLabel(userItem.status) }}</span>
                        <span class="app-badge bg-indigo-50 text-indigo-700">{{ userItem.role }}</span>
                    </div>
                </div>
            </section>

            <form class="app-card space-y-5 p-5" @submit.prevent="form.put(route('users.update', userItem.id))">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Data user</h2>
                    <p class="mt-1 text-sm text-slate-500">Ubah data lalu simpan jika ada perubahan. Kosongkan password jika tidak ingin mengganti.</p>
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    <label class="text-sm font-semibold text-slate-700">Nama<input v-model="form.name" class="app-input mt-2 w-full" /></label>
                    <label class="text-sm font-semibold text-slate-700">Email<input v-model="form.email" type="email" class="app-input mt-2 w-full" /></label>
                    <label class="text-sm font-semibold text-slate-700">Password Baru<input v-model="form.password" type="password" class="app-input mt-2 w-full" /></label>
                    <label class="text-sm font-semibold text-slate-700">Guru Terkait<select v-model="form.teacher_id" class="app-input mt-2 w-full" :disabled="form.role === 'wali-murid'"><option value="">-</option><option v-for="teacher in teachers" :key="teacher.id" :value="teacher.id">{{ teacher.full_name }}</option></select><span class="mt-1 block text-xs font-normal text-slate-500">Saat ini: {{ teacherName(form.teacher_id) }}</span></label>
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
                    <button type="button" class="app-button-danger gap-2" @click="destroy"><Icon name="trash" class="h-4 w-4" />Remove</button>
                    <Link :href="route('users.index')" class="app-button-secondary gap-2"><Icon name="arrow-left" class="h-4 w-4" />Kembali</Link>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
