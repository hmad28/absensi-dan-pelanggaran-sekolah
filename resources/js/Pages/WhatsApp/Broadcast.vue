<script setup lang="ts">
import Icon from '@/Components/App/Icon.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps<{ classes: any[]; filters: { class_id?: string; date: string }; items: any[] }>();
const classId = ref(props.filters.class_id ?? '');
const date = ref(props.filters.date);
const selectedIds = ref<string[]>(props.items.filter((item) => item.can_send).map((item) => item.attendance_id));
const eligibleItems = computed(() => props.items.filter((item) => item.can_send));
const form = useForm({ attendance_ids: [] as string[], confirm_broadcast: false });

const loadPreview = () => router.get(route('whatsapp.broadcast'), { class_id: classId.value, date: date.value }, { preserveState: true });
const submit = () => {
    form.attendance_ids = selectedIds.value;
    form.post(route('whatsapp.broadcast.prepare'));
};
</script>

<template>
    <Head title="Broadcast WhatsApp" />
    <AuthenticatedLayout>
        <template #header>
            <p class="page-kicker">Broadcast manual</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Broadcast WhatsApp Kelas</h1>
        </template>

        <div class="space-y-5">
            <section class="app-card p-5">
                <div class="grid gap-3 lg:grid-cols-[1fr_1fr_auto] lg:items-end">
                    <label class="text-sm font-semibold text-slate-700">
                        Kelas
                        <select v-model="classId" class="app-input mt-2 w-full">
                            <option value="">Pilih kelas</option>
                            <option v-for="item in classes" :key="item.id" :value="item.id">{{ item.display_name }}</option>
                        </select>
                    </label>
                    <label class="text-sm font-semibold text-slate-700">
                        Tanggal absensi
                        <input v-model="date" type="date" class="app-input mt-2 w-full" />
                    </label>
                    <button type="button" class="app-button-secondary inline-flex items-center justify-center gap-2" :disabled="!classId" @click="loadPreview">
                        <Icon name="search" class="h-4 w-4" /> Preview
                    </button>
                </div>
            </section>

            <section class="app-card p-5">
                <div class="flex flex-col justify-between gap-3 lg:flex-row lg:items-center">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Daftar pesan</h2>
                        <p class="mt-1 text-sm text-slate-500">{{ eligibleItems.length }} pesan valid dari {{ items.length }} data absensi.</p>
                    </div>
                    <span class="app-badge bg-amber-50 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300">Maks. 10 link otomatis dibuka setelah submit</span>
                </div>

                <div class="mt-5 space-y-3">
                    <article v-for="item in items" :key="item.attendance_id" class="rounded-3xl border border-slate-100 bg-white p-4 shadow-sm shadow-slate-200/60 dark:border-slate-800 dark:bg-slate-900 dark:shadow-black/20">
                        <div class="flex flex-col gap-3 lg:flex-row lg:items-start lg:justify-between">
                            <label class="flex items-start gap-3">
                                <input v-model="selectedIds" type="checkbox" class="mt-1 h-5 w-5 rounded border-slate-300 text-[#FF5A1E]" :value="item.attendance_id" :disabled="!item.can_send" />
                                <span>
                                    <span class="block font-bold text-slate-900">{{ item.student.full_name }}</span>
                                    <span class="block text-xs text-slate-500">{{ item.student.class_name }} · {{ item.status }}</span>
                                </span>
                            </label>
                            <span class="app-badge" :class="item.can_send ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300' : 'bg-red-50 text-red-700 dark:bg-red-500/15 dark:text-red-300'">{{ item.can_send ? 'Siap' : 'Tidak bisa' }}</span>
                        </div>
                        <p v-if="item.error" class="mt-3 rounded-2xl bg-red-50 p-3 text-sm text-red-700 dark:bg-red-500/15 dark:text-red-300">{{ item.error }}</p>
                        <textarea v-else class="app-input mt-3 min-h-32 w-full text-sm leading-6" readonly :value="item.preview.message"></textarea>
                    </article>
                    <p v-if="items.length === 0" class="rounded-2xl bg-slate-50 p-5 text-center text-sm text-slate-500 dark:bg-slate-800 dark:text-slate-400">Pilih kelas dan tanggal untuk melihat preview broadcast.</p>
                </div>

                <form class="mt-5 space-y-4 border-t border-slate-100 pt-5 dark:border-slate-800" @submit.prevent="submit">
                    <label class="flex items-start gap-3 rounded-2xl bg-amber-50 p-4 text-sm text-amber-800 dark:bg-amber-500/15 dark:text-amber-200">
                        <input v-model="form.confirm_broadcast" type="checkbox" class="mt-0.5 h-5 w-5 rounded border-amber-300 text-[#FF5A1E]" />
                        <span>Saya sudah cek preview dan paham broadcast hanya menyiapkan link WhatsApp, bukan mengirim otomatis.</span>
                    </label>
                    <button type="submit" class="app-button-primary inline-flex w-full items-center justify-center gap-2 lg:w-auto" :disabled="selectedIds.length === 0 || form.processing">
                        <Icon name="send" class="h-4 w-4" /> Catat {{ selectedIds.length }} Pesan Broadcast
                    </button>
                </form>
            </section>
        </div>
    </AuthenticatedLayout>
</template>
