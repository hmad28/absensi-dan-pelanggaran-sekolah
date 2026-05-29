<script setup lang="ts">
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps<{
    canResetPassword?: boolean;
    status?: string;
}>();

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => {
            form.reset('password');
        },
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Masuk" />

        <div class="mb-8">
            <p class="page-kicker">Panel sekolah</p>
            <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900">Masuk ke Cahaya Sunnah</h2>
            <p class="mt-2 text-sm leading-6 text-slate-500">Gunakan akun yang diberikan admin sekolah untuk mengelola data dan absensi.</p>
        </div>

        <div v-if="status" class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            {{ status }}
        </div>

        <form class="space-y-5" @submit.prevent="submit">
            <div>
                <InputLabel for="email" value="Email" />
                <TextInput id="email" name="email" type="email" class="mt-2 block w-full" v-model="form.email" required autofocus autocomplete="username" placeholder="admin@cahayasunnah.local" />
                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div>
                <InputLabel for="password" value="Password" />
                <TextInput id="password" name="password" type="password" class="mt-2 block w-full" v-model="form.password" required autocomplete="current-password" placeholder="Masukkan password" />
                <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <div class="flex items-center justify-between gap-3">
                <label class="flex items-center">
                    <Checkbox name="remember" v-model:checked="form.remember" />
                    <span class="ms-2 text-sm font-medium text-slate-600">Ingat saya</span>
                </label>
                <Link v-if="canResetPassword" :href="route('password.request')" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700">
                    Lupa password?
                </Link>
            </div>

            <PrimaryButton class="w-full" :disabled="form.processing">
                Masuk ke Dashboard
            </PrimaryButton>
        </form>
    </GuestLayout>
</template>
