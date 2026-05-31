<script setup lang="ts">
import Icon from '@/Components/App/Icon.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { formatDate } from '@/lib/datetime';
import { Head, router, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

type Holiday = {
    id: string;
    date: string;
    name: string;
    description: string | null;
    status: 'active' | 'inactive';
};

const props = defineProps<{
    holidays: Holiday[];
    month: string;
    monthLabel: string;
    previousMonth: string;
    nextMonth: string;
    calendarStart: string;
    calendarEnd: string;
}>();

const localDate = (value: string) => new Date(`${value}T00:00:00`);
const localDateKey = (date: Date) => {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');

    return `${year}-${month}-${day}`;
};
const todayKey = localDateKey(new Date());
const selectedDate = ref(todayKey.startsWith(props.month) ? todayKey : props.month + '-01');
const modalOpen = ref(false);
const editingHoliday = ref<Holiday | null>(null);

const form = useForm({
    date: selectedDate.value,
    name: '',
    description: '',
    status: 'active' as 'active' | 'inactive',
});

const dayNumber = (value: string) => localDate(value).getDate();
const isCurrentMonth = (value: string) => value.startsWith(props.month);
const isToday = (value: string) => value === todayKey;

const calendarDays = computed(() => {
    const days = [];
    const cursor = localDate(props.calendarStart);
    const end = localDate(props.calendarEnd);

    while (cursor <= end) {
        days.push(localDateKey(cursor));
        cursor.setDate(cursor.getDate() + 1);
    }

    return days;
});

const holidaysByDate = computed(() => props.holidays.reduce<Record<string, Holiday[]>>((grouped, holiday) => {
    const key = holiday.date.slice(0, 10);
    grouped[key] = grouped[key] ?? [];
    grouped[key].push(holiday);
    return grouped;
}, {}));

const currentMonthHolidays = computed(() => props.holidays.filter((holiday) => holiday.date.startsWith(props.month)));
const selectedHolidays = computed(() => holidaysByDate.value[selectedDate.value] ?? []);

const goToMonth = (month: string) => router.get(route('academic-calendar.holidays.index'), { month }, { preserveState: true, preserveScroll: true });

const openCreate = (date = selectedDate.value) => {
    editingHoliday.value = null;
    form.clearErrors();
    form.reset();
    form.date = date;
    form.status = 'active';
    modalOpen.value = true;
};

const openEdit = (holiday: Holiday) => {
    editingHoliday.value = holiday;
    form.clearErrors();
    form.date = holiday.date.slice(0, 10);
    form.name = holiday.name;
    form.description = holiday.description ?? '';
    form.status = holiday.status;
    modalOpen.value = true;
};

const closeModal = () => {
    modalOpen.value = false;
    editingHoliday.value = null;
    form.clearErrors();
};

const submit = () => {
    if (editingHoliday.value) {
        form.put(route('academic-calendar.holidays.update', editingHoliday.value.id), {
            preserveScroll: true,
            onSuccess: closeModal,
        });
        return;
    }

    form.post(route('academic-calendar.holidays.store'), {
        preserveScroll: true,
        onSuccess: closeModal,
    });
};

const removeHoliday = () => {
    if (!editingHoliday.value || !confirm('Hapus hari libur ini?')) {
        return;
    }

    form.delete(route('academic-calendar.holidays.destroy', editingHoliday.value.id), {
        preserveScroll: true,
        onSuccess: closeModal,
    });
};
</script>

<template>
    <Head title="Kalender Akademik" />
    <AuthenticatedLayout>
        <template #header>
            <p class="page-kicker">Hari efektif sekolah</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 dark:text-white">Kalender Akademik</h1>
        </template>

        <div class="space-y-5">
            <section class="app-card overflow-hidden">
                <div class="bg-gradient-to-br from-[#1A1D20] via-slate-900 to-[#2E7D32] p-5 text-white md:p-6">
                    <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#99CC33]">Panel kalender</p>
                            <h2 class="mt-2 text-3xl font-black tracking-tight md:text-4xl">{{ monthLabel }}</h2>
                            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-200">Tanggal aktif otomatis jadi hari libur: siswa tidak dihitung Alpha dan QR scanner ditolak pada tanggal itu.</p>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <button type="button" class="rounded-2xl border border-white/15 bg-white/10 px-4 py-2 text-sm font-bold text-white backdrop-blur hover:bg-white/20" @click="goToMonth(previousMonth)">
                                Bulan lalu
                            </button>
                            <button type="button" class="rounded-2xl border border-white/15 bg-white/10 px-4 py-2 text-sm font-bold text-white backdrop-blur hover:bg-white/20" @click="goToMonth(nextMonth)">
                                Bulan depan
                            </button>
                            <button type="button" class="inline-flex items-center gap-2 rounded-2xl bg-[#FF5A1E] px-4 py-2 text-sm font-bold text-white shadow-lg shadow-orange-950/30 hover:bg-orange-500" @click="openCreate()">
                                <Icon name="plus" class="h-4 w-4" />Tambah Libur
                            </button>
                        </div>
                    </div>
                </div>

                <div class="grid gap-5 p-4 xl:grid-cols-[1fr_320px] xl:p-5">
                    <div class="overflow-hidden rounded-3xl border border-slate-100 bg-slate-50 dark:border-slate-800 dark:bg-slate-950/60">
                        <div class="grid grid-cols-7 border-b border-slate-200 bg-white text-center text-xs font-black uppercase tracking-[0.14em] text-slate-500 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-400">
                            <div class="py-3">Sen</div>
                            <div class="py-3">Sel</div>
                            <div class="py-3">Rab</div>
                            <div class="py-3">Kam</div>
                            <div class="py-3">Jum</div>
                            <div class="py-3">Sab</div>
                            <div class="py-3">Min</div>
                        </div>

                        <div class="grid grid-cols-7">
                            <button
                                v-for="day in calendarDays"
                                :key="day"
                                type="button"
                                class="group min-h-28 border-b border-r border-slate-200 p-2 text-left transition hover:bg-orange-50 focus:outline-none focus:ring-2 focus:ring-[#FF5A1E] dark:border-slate-800 dark:hover:bg-orange-500/10 sm:min-h-32"
                                :class="[
                                    isCurrentMonth(day) ? 'bg-white dark:bg-slate-900' : 'bg-slate-100/80 text-slate-400 dark:bg-slate-950 dark:text-slate-600',
                                    selectedDate === day ? 'ring-2 ring-inset ring-[#FF5A1E]' : '',
                                ]"
                                @click="selectedDate = day"
                                @dblclick="openCreate(day)"
                            >
                                <div class="flex items-center justify-between gap-2">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-full text-sm font-black" :class="isToday(day) ? 'bg-[#99CC33] text-slate-950' : 'text-slate-800 dark:text-slate-100'">{{ dayNumber(day) }}</span>
                                    <span v-if="holidaysByDate[day]?.length" class="rounded-full bg-[#FF5A1E] px-2 py-0.5 text-[10px] font-black text-white">{{ holidaysByDate[day].length }}</span>
                                </div>
                                <div class="mt-2 space-y-1">
                                    <button
                                        v-for="holiday in holidaysByDate[day] ?? []"
                                        :key="holiday.id"
                                        type="button"
                                        class="w-full rounded-xl px-2 py-1 text-left text-xs font-bold leading-4 transition"
                                        :class="holiday.status === 'active' ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100 dark:bg-emerald-500/15 dark:text-emerald-200 dark:hover:bg-emerald-500/25' : 'bg-slate-100 text-slate-500 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700'"
                                        @click.stop="openEdit(holiday)"
                                    >
                                        {{ holiday.name }}
                                    </button>
                                </div>
                                <p v-if="!holidaysByDate[day]?.length" class="mt-6 hidden text-center text-xs font-semibold text-slate-300 group-hover:block dark:text-slate-600">Double click tambah</p>
                            </button>
                        </div>
                    </div>

                    <aside class="space-y-4">
                        <div class="rounded-3xl border border-slate-100 bg-white p-4 shadow-sm shadow-slate-200/60 dark:border-slate-800 dark:bg-slate-900 dark:shadow-black/20">
                            <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#FF5A1E]">Tanggal dipilih</p>
                            <h3 class="mt-2 text-xl font-black text-slate-900 dark:text-white">{{ formatDate(selectedDate) }}</h3>
                            <div class="mt-4 space-y-2">
                                <button v-for="holiday in selectedHolidays" :key="holiday.id" type="button" class="w-full rounded-2xl border border-slate-100 p-3 text-left hover:border-[#FF5A1E] dark:border-slate-800 dark:hover:border-orange-400" @click="openEdit(holiday)">
                                    <div class="flex items-center justify-between gap-3">
                                        <p class="font-bold text-slate-900 dark:text-white">{{ holiday.name }}</p>
                                        <span class="app-badge" :class="holiday.status === 'active' ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300' : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300'">{{ holiday.status === 'active' ? 'Aktif' : 'Nonaktif' }}</span>
                                    </div>
                                    <p v-if="holiday.description" class="mt-2 text-sm text-slate-500 dark:text-slate-400">{{ holiday.description }}</p>
                                </button>
                                <p v-if="!selectedHolidays.length" class="rounded-2xl bg-slate-50 p-4 text-sm text-slate-500 dark:bg-slate-800 dark:text-slate-400">Belum ada libur di tanggal ini.</p>
                            </div>
                            <button type="button" class="app-button-secondary mt-4 w-full justify-center" @click="openCreate(selectedDate)">Tambah di tanggal ini</button>
                        </div>

                        <div class="rounded-3xl border border-slate-100 bg-white p-4 shadow-sm shadow-slate-200/60 dark:border-slate-800 dark:bg-slate-900 dark:shadow-black/20">
                            <p class="text-xs font-bold uppercase tracking-[0.16em] text-slate-400">Libur bulan ini</p>
                            <div class="mt-3 space-y-2">
                                <button v-for="holiday in currentMonthHolidays" :key="holiday.id" type="button" class="flex w-full items-center gap-3 rounded-2xl bg-slate-50 p-3 text-left hover:bg-orange-50 dark:bg-slate-800 dark:hover:bg-orange-500/10" @click="selectedDate = holiday.date.slice(0, 10)">
                                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white text-lg font-black text-[#FF5A1E] shadow-sm dark:bg-slate-900">{{ dayNumber(holiday.date.slice(0, 10)) }}</span>
                                    <span class="min-w-0">
                                        <span class="block truncate font-bold text-slate-900 dark:text-white">{{ holiday.name }}</span>
                                        <span class="text-xs text-slate-500 dark:text-slate-400">{{ holiday.status === 'active' ? 'Aktif' : 'Nonaktif' }}</span>
                                    </span>
                                </button>
                                <p v-if="!currentMonthHolidays.length" class="rounded-2xl bg-slate-50 p-4 text-sm text-slate-500 dark:bg-slate-800 dark:text-slate-400">Belum ada libur bulan ini.</p>
                            </div>
                        </div>
                    </aside>
                </div>
            </section>
        </div>

        <div v-if="modalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/70 p-4 backdrop-blur-sm" @click.self="closeModal">
            <form class="w-full max-w-xl rounded-[2rem] border border-slate-100 bg-white p-5 shadow-2xl shadow-black/30 dark:border-slate-800 dark:bg-slate-900" @submit.prevent="submit">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#FF5A1E]">{{ editingHoliday ? 'Edit hari libur' : 'Tambah hari libur' }}</p>
                        <h2 class="mt-2 text-2xl font-black text-slate-900 dark:text-white">{{ form.date ? formatDate(form.date) : 'Pilih tanggal' }}</h2>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Tanggal aktif tidak dihitung Alpha dan QR scanner ditolak.</p>
                    </div>
                    <button type="button" class="rounded-full bg-slate-100 p-2 text-slate-500 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700" @click="closeModal">
                        <Icon name="x" class="h-5 w-5" />
                    </button>
                </div>

                <div class="mt-5 grid gap-4 md:grid-cols-2">
                    <label class="text-sm font-semibold text-slate-700 dark:text-slate-200">Tanggal
                        <input v-model="form.date" type="date" class="app-input mt-2 w-full" />
                        <p class="mt-1 text-sm text-red-600 dark:text-red-300">{{ form.errors.date }}</p>
                    </label>
                    <label class="text-sm font-semibold text-slate-700 dark:text-slate-200">Status
                        <select v-model="form.status" class="app-input mt-2 w-full">
                            <option value="active">Aktif</option>
                            <option value="inactive">Nonaktif</option>
                        </select>
                        <p class="mt-1 text-sm text-red-600 dark:text-red-300">{{ form.errors.status }}</p>
                    </label>
                    <label class="text-sm font-semibold text-slate-700 dark:text-slate-200 md:col-span-2">Nama
                        <input v-model="form.name" class="app-input mt-2 w-full" placeholder="Libur nasional / kegiatan sekolah" />
                        <p class="mt-1 text-sm text-red-600 dark:text-red-300">{{ form.errors.name }}</p>
                    </label>
                    <label class="text-sm font-semibold text-slate-700 dark:text-slate-200 md:col-span-2">Deskripsi
                        <textarea v-model="form.description" class="app-input mt-2 min-h-28 w-full" placeholder="Catatan opsional"></textarea>
                        <p class="mt-1 text-sm text-red-600 dark:text-red-300">{{ form.errors.description }}</p>
                    </label>
                </div>

                <div class="mt-5 flex flex-col-reverse gap-2 border-t border-slate-100 pt-5 dark:border-slate-800 sm:flex-row sm:justify-between">
                    <button v-if="editingHoliday" type="button" class="rounded-2xl bg-red-50 px-4 py-2 text-sm font-bold text-red-700 hover:bg-red-100 dark:bg-red-500/15 dark:text-red-300 dark:hover:bg-red-500/25" :disabled="form.processing" @click="removeHoliday">
                        Hapus
                    </button>
                    <span v-else></span>
                    <div class="flex flex-col gap-2 sm:flex-row">
                        <button type="button" class="app-button-secondary justify-center" @click="closeModal">Batal</button>
                        <button type="submit" class="app-button-primary justify-center gap-2" :disabled="form.processing">
                            <Icon name="save" class="h-4 w-4" />Simpan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
