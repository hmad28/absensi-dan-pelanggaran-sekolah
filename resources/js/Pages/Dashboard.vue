<script setup lang="ts">
import Icon from '@/Components/App/Icon.vue';
import ThresholdBadge from '@/Components/Violations/ThresholdBadge.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { formatDate } from '@/lib/datetime';
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';

type AttendanceCount = { code: string; name: string; color: string; total: number };
type TopStudent = { student_id: string; student_name: string; class_name: string; total_points: number };
type CategoryChart = { label: string; total: number };
type AttendanceTrend = { date: string; label: string; statuses: AttendanceCount[] };

const statusIcon = (code: string) => {
    const normalized = code.toUpperCase();

    if (normalized === 'H') return 'check-circle';
    if (normalized === 'T') return 'clock';
    if (normalized === 'I') return 'file-text';
    if (normalized === 'S') return 'heart-pulse';

    return 'x-circle';
};

const props = defineProps<{
    attendanceSummary: { date: string; students: AttendanceCount[]; teachers: AttendanceCount[] };
    violationSummary: { pending_count: number; top_students: TopStudent[] };
    masterDataSummary: { active_students: number; active_teachers: number };
    chartSummary: { attendanceTrend: AttendanceTrend[]; violationCategories: CategoryChart[]; characterCategories: CategoryChart[] };
}>();

const maxAttendanceTrend = computed(() => Math.max(1, ...props.chartSummary.attendanceTrend.flatMap((day) => day.statuses.map((status) => status.total))));
const maxViolationCategory = computed(() => Math.max(1, ...props.chartSummary.violationCategories.map((item) => item.total)));
const maxCharacterCategory = computed(() => Math.max(1, ...props.chartSummary.characterCategories.map((item) => item.total)));
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <p class="page-kicker">Ringkasan hari ini</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Dashboard</h1>
        </template>

        <div class="space-y-6">
            <section class="overflow-hidden rounded-3xl bg-gradient-to-br from-[#FF5A1E] via-[#ff7a3d] to-[#1A1D20] p-6 text-white shadow-xl shadow-orange-200">
                <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.25em] text-orange-100">Cahaya Sunnah</p>
                        <h2 class="mt-3 max-w-2xl text-3xl font-bold tracking-tight">Pantau operasional sekolah dari satu tempat.</h2>
                        <p class="mt-2 text-sm text-orange-50">Data absensi, pelanggaran, siswa, dan guru tersaji ringkas untuk keputusan harian.</p>
                    </div>
                    <p class="rounded-2xl bg-white/15 px-4 py-3 text-sm font-medium text-white ring-1 ring-white/20">{{ formatDate(attendanceSummary.date) }}</p>
                </div>
            </section>

            <div class="grid gap-4 md:grid-cols-3">
                <div class="app-card p-5">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <div class="text-sm font-medium text-slate-500">Siswa Aktif</div>
                            <div class="mt-2 text-4xl font-bold tracking-tight text-slate-900">{{ masterDataSummary.active_students }}</div>
                        </div>
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#FF5A1E]/10 text-[#FF5A1E]"><Icon name="users" class="h-6 w-6" /></div>
                    </div>
                </div>
                <div class="app-card p-5">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <div class="text-sm font-medium text-slate-500">Guru Aktif</div>
                            <div class="mt-2 text-4xl font-bold tracking-tight text-slate-900">{{ masterDataSummary.active_teachers }}</div>
                        </div>
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#99CC33]/15 text-[#5f8f12]"><Icon name="user-check" class="h-6 w-6" /></div>
                    </div>
                </div>
                <div class="app-card p-5">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <div class="text-sm font-medium text-slate-500">Menunggu Validasi</div>
                            <div class="mt-2 text-4xl font-bold tracking-tight text-slate-900">{{ violationSummary.pending_count }}</div>
                        </div>
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#FF5A1E]/10 text-[#FF5A1E]"><Icon name="clock" class="h-6 w-6" /></div>
                    </div>
                    <Link :href="route('student-violations.pending')" class="mt-4 inline-flex text-sm font-semibold text-[#99CC33] hover:text-[#7aaa25]">Lihat validasi</Link>
                </div>
            </div>

            <div class="grid gap-4 lg:grid-cols-2">
                <section class="app-card p-5">
                    <div class="mb-5 flex items-center justify-between gap-3">
                        <div>
                            <h2 class="font-bold text-slate-900">Absensi Siswa Hari Ini</h2>
                            <p class="text-sm text-slate-500">{{ formatDate(attendanceSummary.date) }}</p>
                        </div>
                        <Link :href="route('attendance.students.index')" class="app-button-primary gap-2"><Icon name="plus" class="h-4 w-4" />Input absensi</Link>
                    </div>
                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-5">
                        <div v-for="status in attendanceSummary.students" :key="status.code" class="rounded-2xl border border-slate-200 bg-white p-3 text-center shadow-sm">
                            <Icon :name="statusIcon(status.code)" class="mx-auto h-5 w-5 text-[#FF5A1E]" />
                            <div class="mt-2 text-xs font-bold uppercase text-[#99CC33]">{{ status.code }}</div>
                            <div class="mt-1 text-2xl font-bold text-[#1A1D20]">{{ status.total }}</div>
                            <div class="text-xs font-medium text-slate-500">{{ status.name }}</div>
                        </div>
                    </div>
                </section>

                <section class="app-card p-5">
                    <div class="mb-5 flex items-center justify-between gap-3">
                        <div>
                            <h2 class="font-bold text-slate-900">Absensi Guru Hari Ini</h2>
                            <p class="text-sm text-slate-500">{{ formatDate(attendanceSummary.date) }}</p>
                        </div>
                        <Link :href="route('attendance.teachers.index')" class="app-button-primary gap-2"><Icon name="plus" class="h-4 w-4" />Input absensi</Link>
                    </div>
                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-5">
                        <div v-for="status in attendanceSummary.teachers" :key="status.code" class="rounded-2xl border border-slate-200 bg-white p-3 text-center shadow-sm">
                            <Icon :name="statusIcon(status.code)" class="mx-auto h-5 w-5 text-[#99CC33]" />
                            <div class="mt-2 text-xs font-bold uppercase text-[#FF5A1E]">{{ status.code }}</div>
                            <div class="mt-1 text-2xl font-bold text-[#1A1D20]">{{ status.total }}</div>
                            <div class="text-xs font-medium text-slate-500">{{ status.name }}</div>
                        </div>
                    </div>
                </section>
            </div>

            <div class="grid gap-4 xl:grid-cols-[1.4fr_1fr]">
                <section class="app-card p-5">
                    <div class="mb-5 flex items-center justify-between gap-3">
                        <div>
                            <h2 class="font-bold text-slate-900">Tren Absensi Siswa 7 Hari</h2>
                            <p class="text-sm text-slate-500">Grafik batang ringan tanpa koneksi internet.</p>
                        </div>
                    </div>
                    <div class="flex min-h-56 items-end gap-3 overflow-x-auto pb-2">
                        <div v-for="day in chartSummary.attendanceTrend" :key="day.date" class="flex min-w-20 flex-1 flex-col items-center gap-2">
                            <div class="flex h-40 w-full items-end gap-1 rounded-2xl bg-slate-50 p-2">
                                <div v-for="status in day.statuses" :key="status.code" class="flex flex-1 flex-col items-center justify-end gap-1">
                                    <div class="w-full rounded-t-lg bg-[#FF5A1E]" :style="{ height: `${Math.max(6, (status.total / maxAttendanceTrend) * 130)}px`, opacity: status.total ? 1 : 0.18 }"></div>
                                    <span class="text-[10px] font-bold text-slate-400">{{ status.code }}</span>
                                </div>
                            </div>
                            <span class="text-xs font-semibold text-slate-500">{{ day.label }}</span>
                        </div>
                    </div>
                </section>

                <section class="app-card p-5">
                    <h2 class="font-bold text-slate-900">Monitoring Semester</h2>
                    <p class="mt-1 text-sm text-slate-500">Pelanggaran dan poin karakter per kategori.</p>
                    <div class="mt-5 space-y-5">
                        <div>
                            <h3 class="text-xs font-bold uppercase tracking-[0.16em] text-[#FF5A1E]">Pelanggaran</h3>
                            <div class="mt-3 space-y-3">
                                <div v-for="item in chartSummary.violationCategories" :key="item.label" class="space-y-1">
                                    <div class="flex justify-between text-sm font-semibold text-slate-700"><span>{{ item.label }}</span><span>{{ item.total }}</span></div>
                                    <div class="h-2 rounded-full bg-slate-100"><div class="h-2 rounded-full bg-[#FF5A1E]" :style="{ width: `${(item.total / maxViolationCategory) * 100}%` }"></div></div>
                                </div>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-xs font-bold uppercase tracking-[0.16em] text-[#99CC33]">Poin Karakter</h3>
                            <div v-if="chartSummary.characterCategories.length" class="mt-3 space-y-3">
                                <div v-for="item in chartSummary.characterCategories" :key="item.label" class="space-y-1">
                                    <div class="flex justify-between text-sm font-semibold text-slate-700"><span>{{ item.label }}</span><span>{{ item.total }}</span></div>
                                    <div class="h-2 rounded-full bg-slate-100"><div class="h-2 rounded-full bg-[#99CC33]" :style="{ width: `${(item.total / maxCharacterCategory) * 100}%` }"></div></div>
                                </div>
                            </div>
                            <p v-else class="mt-3 rounded-2xl border border-dashed border-slate-200 bg-slate-50 p-3 text-sm text-slate-500">Belum ada poin karakter semester ini.</p>
                        </div>
                    </div>
                </section>
            </div>

            <section class="app-card overflow-hidden">
                <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
                    <div>
                        <h2 class="font-bold text-slate-900">Siswa dengan Poin Tertinggi Semester Ini</h2>
                        <p class="text-sm text-slate-500">Hanya menghitung pelanggaran tervalidasi.</p>
                    </div>
                    <Link :href="route('student-violations.index')" class="text-sm font-semibold text-[#FF5A1E] hover:text-[#e84d15]">Lihat pelanggaran</Link>
                </div>
                <div v-if="violationSummary.top_students.length" class="overflow-x-auto">
                    <table class="app-table">
                        <thead>
                            <tr>
                                <th>Siswa</th>
                                <th>Kelas</th>
                                <th>Poin</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="student in violationSummary.top_students" :key="student.student_id">
                                <td class="font-semibold text-slate-900">{{ student.student_name }}</td>
                                <td>{{ student.class_name }}</td>
                                <td><ThresholdBadge :points="student.total_points" :thresholds="[]" /></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <p v-else class="m-5 rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-4 text-sm text-slate-500">Belum ada pelanggaran tervalidasi semester ini.</p>
            </section>
        </div>
    </AuthenticatedLayout>
</template>
