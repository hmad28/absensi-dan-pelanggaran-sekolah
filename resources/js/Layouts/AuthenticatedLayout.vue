<script setup lang="ts">
import FlashMessage from '@/Components/App/FlashMessage.vue';
import Icon from '@/Components/App/Icon.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import { Link, usePage } from '@inertiajs/vue3';
import { computed, nextTick, onMounted, onUnmounted, ref, watch } from 'vue';

const page = usePage();
const user = computed(() => (page.props.auth as any).user);
const permissions = computed(() => new Set((user.value?.permissions ?? []) as string[]));
const unreadNotifications = computed(() => (page.props.auth as any).unreadNotifications ?? 0);

const can = (permission: string) => permissions.value.has(permission);
const hasRole = (role: string) => ((user.value?.roles ?? []) as string[]).includes(role);
const mobileMenuOpen = ref(false);
const darkMode = ref(false);
const sidebarRef = ref<HTMLElement | null>(null);
const mobileMenuRef = ref<HTMLElement | null>(null);
const sidebarScrollKey = 'cs.sidebar.scrollTop';
const mobileMenuScrollKey = 'cs.mobileMenu.scrollTop';

const rememberScroll = (key: string, element: HTMLElement | null) => {
    if (element) {
        sessionStorage.setItem(key, String(element.scrollTop));
    }
};

const restoreScroll = (key: string, element: HTMLElement | null) => {
    if (!element) {
        return;
    }

    element.scrollTop = Number(sessionStorage.getItem(key) ?? 0);
};

const applyTheme = () => {
    document.documentElement.classList.toggle('dark', darkMode.value);
    localStorage.setItem('theme', darkMode.value ? 'dark' : 'light');
};

const toggleTheme = () => {
    darkMode.value = !darkMode.value;
    applyTheme();
};

onMounted(() => {
    darkMode.value = localStorage.getItem('theme') === 'dark';
    applyTheme();
    nextTick(() => restoreScroll(sidebarScrollKey, sidebarRef.value));
});

onUnmounted(() => rememberScroll(sidebarScrollKey, sidebarRef.value));

watch(mobileMenuOpen, (open) => {
    if (open) {
        nextTick(() => restoreScroll(mobileMenuScrollKey, mobileMenuRef.value));
    }
});

const navGroups = computed(() => [
    {
        label: 'Utama',
        items: [{ label: 'Dashboard', shortLabel: 'Home', href: route('dashboard'), active: route().current('dashboard'), show: true, icon: 'layout-dashboard' }],
    },
    {
        label: 'Wali Murid',
        items: [{ label: 'Laporan Anak', shortLabel: 'Anak', href: route('guardian.dashboard'), active: route().current('guardian.*'), show: can('guardians.view-dashboard'), icon: 'file-text' }],
    },
    {
        label: 'Master Data',
        items: [
            { label: 'Data Siswa', shortLabel: 'Siswa', href: route('students.index'), active: route().current('students.*'), show: can('students.view'), icon: 'users' },
            { label: 'Data Guru', shortLabel: 'Guru', href: route('teachers.index'), active: route().current('teachers.*'), show: can('teachers.view'), icon: 'user-square' },
            { label: 'Kelas', shortLabel: 'Kelas', href: route('classes.index'), active: route().current('classes.*'), show: can('classes.manage'), icon: 'graduation-cap' },
        ],
    },
    {
        label: 'Operasional',
        items: [
            { label: 'Absensi Siswa', shortLabel: 'Absensi', href: route('attendance.students.index'), active: route().current('attendance.students.*'), show: can('attendance.students.input') || can('attendance.students.correct'), icon: 'calendar-check' },
            { label: 'Absensi Guru', shortLabel: 'Absensi Guru', href: route('attendance.teachers.index'), active: route().current('attendance.teachers.*'), show: can('attendance.teachers.input') || can('attendance.teachers.correct'), icon: 'calendar-check' },
            { label: 'Pelanggaran', shortLabel: 'Pelanggaran', href: route('student-violations.index'), active: route().current('student-violations.*'), show: can('violations.input') || can('violations.validate'), icon: 'shield-alert' },
            { label: 'Jenis Pelanggaran', shortLabel: 'Jenis', href: route('violation-types.index'), active: route().current('violation-types.*'), show: can('violations.manage-types'), icon: 'gavel' },
            { label: 'Poin Karakter', shortLabel: 'Karakter', href: route('student-character-points.index'), active: route().current('student-character-points.*'), show: can('character-points.view') || can('character-points.input'), icon: 'heart-pulse' },
            { label: 'Jenis Poin Karakter', shortLabel: 'Jenis Poin', href: route('character-point-types.index'), active: route().current('character-point-types.*'), show: can('character-points.manage-types'), icon: 'clipboard-list' },
            { label: 'Kirim WhatsApp', shortLabel: 'WA', href: route('whatsapp.index'), active: route().current('whatsapp.*'), show: can('whatsapp.view'), icon: 'send' },
            { label: 'Notifikasi', shortLabel: 'Notif', href: route('notifications.index'), active: route().current('notifications.*'), show: can('notifications.view'), icon: 'alert-circle' },
        ],
    },
    {
        label: 'Sistem',
        items: [
            { label: 'Laporan', shortLabel: 'Laporan', href: route('reports.index'), active: route().current('reports.*') && !route().current('reports.students.*'), show: can('reports.view-all') || can('reports.print'), icon: 'file-text' },
            { label: 'Laporan Murid', shortLabel: 'Rapor', href: route('reports.students.index'), active: route().current('reports.students.*'), show: can('reports.view-all') || hasRole('guru-kelas'), icon: 'file-text' },
            { label: 'Backup', shortLabel: 'Backup', href: route('backup.index'), active: route().current('backup.*'), show: can('backup.download'), icon: 'database-backup' },
            { label: 'User', shortLabel: 'User', href: route('users.index'), active: route().current('users.*'), show: can('users.manage'), icon: 'user-cog' },
            { label: 'Pengaturan', shortLabel: 'Setting', href: route('settings.edit'), active: route().current('settings.*'), show: can('settings.manage'), icon: 'settings' },
            { label: 'Kalender Akademik', shortLabel: 'Kalender', href: route('academic-calendar.holidays.index'), active: route().current('academic-calendar.*'), show: can('academic-calendar.manage'), icon: 'calendar-days' },
        ],
    },
]);

const visibleNavGroups = computed(() =>
    navGroups.value
        .map((group) => ({ ...group, items: group.items.filter((item) => item.show) }))
        .filter((group) => group.items.length > 0),
);

const mobilePrimaryNav = computed(() => {
    const items = visibleNavGroups.value.flatMap((group) => group.items);
    const preferred = hasRole('wali-murid') ? ['Laporan Anak'] : ['Dashboard', 'Data Siswa', 'Absensi Siswa', 'Pelanggaran'];

    return preferred.map((label) => items.find((item) => item.label === label)).filter(Boolean);
});

const activeMobilePage = computed(() => visibleNavGroups.value.flatMap((group) => group.items).find((item) => item.active));
</script>

<template>
    <div class="min-h-screen bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100 lg:flex">
        <aside ref="sidebarRef" class="hidden border-r border-white/10 bg-[#1A1D20] text-white lg:sticky lg:top-0 lg:block lg:h-screen lg:w-72 lg:overflow-y-auto" @scroll.passive="rememberScroll(sidebarScrollKey, sidebarRef)">
            <div class="px-6 py-6">
                <Link :href="route('dashboard')" class="flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-[#FF5A1E] to-[#99CC33] text-lg font-black text-white shadow-lg shadow-black/30">CS</span>
                    <span>
                        <span class="block text-lg font-bold tracking-tight">Cahaya Sunnah</span>
                        <span class="block text-xs font-medium text-slate-400">Administrasi Sekolah</span>
                    </span>
                </Link>
            </div>

            <nav class="space-y-6 px-4 pb-6">
                <div v-for="group in navGroups" :key="group.label" class="space-y-2">
                    <p v-if="group.items.some((item) => item.show)" class="px-3 text-[11px] font-bold uppercase tracking-[0.18em] text-slate-500">
                        {{ group.label }}
                    </p>
                    <Link
                        v-for="item in group.items.filter((item) => item.show)"
                        :key="item.label"
                        :href="item.href"
                        preserve-scroll
                        class="flex items-center justify-between rounded-2xl px-3 py-2.5 text-sm font-semibold transition"
                        :class="item.active ? 'bg-[#FF5A1E] text-white shadow-sm shadow-orange-950/30' : 'text-slate-300 hover:bg-white/10 hover:text-white'"
                    >
                        <span class="flex items-center gap-3">
                            <Icon :name="item.icon" class="h-5 w-5" />
                            <span>{{ item.label }}</span>
                        </span>
                        <span v-if="item.label === 'Notifikasi' && unreadNotifications" class="rounded-full bg-[#99CC33] px-2 py-0.5 text-[11px] font-bold text-[#1A1D20]">{{ unreadNotifications }}</span>
                        <span v-else-if="item.active" class="h-2 w-2 rounded-full bg-[#FF5A1E]"></span>
                    </Link>
                </div>
            </nav>
        </aside>

        <div class="min-w-0 flex-1">
            <header class="mobile-topbar lg:hidden">
                <Link :href="route('dashboard')" class="flex min-w-0 items-center gap-3">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-[#FF5A1E] to-[#99CC33] text-sm font-black text-white shadow-lg shadow-orange-200">CS</span>
                    <span class="min-w-0">
                        <span class="block truncate text-sm font-bold text-slate-900 dark:text-slate-100">Cahaya Sunnah</span>
                        <span class="block truncate text-xs text-slate-500 dark:text-slate-400">{{ activeMobilePage?.label ?? 'Dashboard' }}</span>
                    </span>
                </Link>
                <button type="button" class="flex h-11 w-11 items-center justify-center rounded-2xl border border-slate-200 bg-white text-sm font-bold text-[#FF5A1E] shadow-sm dark:border-slate-700 dark:bg-slate-900" aria-label="Buka menu" @click="mobileMenuOpen = true">
                    {{ user?.name?.charAt(0) ?? 'U' }}
                </button>
            </header>

            <header class="sticky top-0 z-20 hidden border-b border-slate-200/80 bg-white/90 backdrop-blur dark:border-slate-800 dark:bg-slate-950/90 lg:block">
                <div class="flex min-h-20 items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                    <div class="min-w-0">
                        <slot name="header" />
                    </div>
                    <button type="button" class="app-button-secondary gap-2" @click="toggleTheme">
                        <Icon :name="darkMode ? 'check-circle' : 'clock'" class="h-4 w-4" />
                        {{ darkMode ? 'Mode gelap' : 'Mode terang' }}
                    </button>
                    <Dropdown align="right" width="48">
                        <template #trigger>
                            <button type="button" class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-white px-3 py-2 text-left shadow-sm transition hover:border-indigo-200 hover:bg-indigo-50/50 dark:border-slate-700 dark:bg-slate-900 dark:hover:border-slate-600 dark:hover:bg-slate-800">
                                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-indigo-100 text-sm font-bold text-[#FF5A1E]">
                                    {{ user?.name?.charAt(0) ?? 'U' }}
                                </span>
                                <span class="hidden sm:block">
                                    <span class="block text-sm font-semibold text-slate-800 dark:text-slate-100">{{ user?.name }}</span>
                                    <span class="block text-xs text-slate-500 dark:text-slate-400">Akun pengguna</span>
                                </span>
                            </button>
                        </template>
                        <template #content>
                            <DropdownLink :href="route('profile.edit')">Profil</DropdownLink>
                            <DropdownLink :href="route('logout')" method="post" as="button">Keluar</DropdownLink>
                        </template>
                    </Dropdown>
                </div>
            </header>

            <FlashMessage />

            <main class="mobile-shell-pad p-4 sm:p-6 lg:p-8">
                <slot />
            </main>
        </div>

        <div v-if="mobileMenuOpen" class="fixed inset-0 z-40 lg:hidden">
            <button type="button" class="absolute inset-0 bg-slate-950/40" aria-label="Tutup menu" @click="mobileMenuOpen = false"></button>
            <div ref="mobileMenuRef" class="absolute inset-x-0 bottom-0 max-h-[82vh] overflow-y-auto rounded-t-[2rem] bg-white p-5 shadow-2xl dark:bg-slate-950" @scroll.passive="rememberScroll(mobileMenuScrollKey, mobileMenuRef)">
                <div class="mx-auto mb-4 h-1.5 w-12 rounded-full bg-slate-200"></div>
                <div class="mb-5 flex items-center justify-between gap-3">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-indigo-500">Menu</p>
                        <h2 class="text-lg font-bold text-slate-900 dark:text-slate-100">Navigasi aplikasi</h2>
                    </div>
                    <button type="button" class="rounded-full bg-slate-100 px-3 py-2 text-sm font-semibold text-slate-600 dark:bg-slate-800 dark:text-slate-300" @click="mobileMenuOpen = false">Tutup</button>
                </div>

                <div class="space-y-5">
                    <div v-for="group in visibleNavGroups" :key="group.label" class="space-y-2">
                        <p class="px-1 text-xs font-bold uppercase tracking-[0.16em] text-slate-400">{{ group.label }}</p>
                        <Link
                            v-for="item in group.items"
                            :key="item.label"
                            :href="item.href"
                            preserve-scroll
                            class="flex items-center gap-3 rounded-2xl px-3 py-3 text-sm font-semibold transition"
                            :class="item.active ? 'bg-indigo-50 text-[#FF5A1E]' : 'text-slate-700 hover:bg-slate-50'"
                            @click="mobileMenuOpen = false"
                        >
                            <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-[#99CC33]/15 text-[#1A1D20]"><Icon :name="item.icon" class="h-5 w-5" /></span>
                            <span>{{ item.label }}</span>
                            <span v-if="item.label === 'Notifikasi' && unreadNotifications" class="ml-auto rounded-full bg-[#FF5A1E] px-2 py-0.5 text-[11px] font-bold text-white">{{ unreadNotifications }}</span>
                        </Link>
                    </div>
                </div>

                <div class="mt-6 grid grid-cols-2 gap-3 border-t border-slate-100 pt-5 dark:border-slate-800">
                    <button type="button" class="app-button-secondary" @click="toggleTheme">{{ darkMode ? 'Mode gelap' : 'Mode terang' }}</button>
                    <Link :href="route('profile.edit')" class="app-button-secondary" @click="mobileMenuOpen = false">Profil</Link>
                    <Link :href="route('logout')" method="post" as="button" class="app-button-primary col-span-2">Keluar</Link>
                </div>
            </div>
        </div>

        <nav class="mobile-bottom-nav lg:hidden">
            <Link
                v-for="item in mobilePrimaryNav"
                :key="item?.label"
                :href="item?.href"
                preserve-scroll
                class="mobile-nav-item"
                :class="item?.active ? 'text-[#FF5A1E]' : 'text-slate-500'"
            >
                <span class="flex h-8 w-8 items-center justify-center rounded-2xl" :class="item?.active ? 'bg-[#FF5A1E]/15' : 'bg-slate-100'"><Icon v-if="item" :name="item.icon" class="h-4 w-4" /></span>
                <span>{{ item?.shortLabel }}</span>
            </Link>
            <button type="button" class="mobile-nav-item text-slate-500" aria-label="Buka menu lengkap" @click="mobileMenuOpen = true">
                <span class="flex h-8 w-8 items-center justify-center rounded-2xl bg-slate-100"><Icon name="settings" class="h-4 w-4" /></span>
                <span>Menu</span>
            </button>
        </nav>
    </div>
</template>
