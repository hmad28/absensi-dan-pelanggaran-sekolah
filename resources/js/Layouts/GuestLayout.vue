<template>
    <div class="relative flex min-h-screen items-center justify-center overflow-hidden bg-slate-950 px-4 py-10">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(99,102,241,0.35),_transparent_34%),radial-gradient(circle_at_bottom_right,_rgba(16,185,129,0.25),_transparent_30%)]"></div>
        <div class="absolute inset-x-0 top-0 h-32 bg-gradient-to-b from-white/10 to-transparent"></div>

        <div class="relative grid w-full max-w-5xl overflow-hidden rounded-3xl border border-white/10 bg-white shadow-2xl shadow-slate-950/40 lg:grid-cols-[1.05fr_0.95fr]">
            <section class="hidden bg-gradient-to-br from-indigo-600 via-indigo-700 to-slate-950 p-10 text-white lg:block">
                <div class="flex h-full flex-col justify-between">
                    <div>
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white text-xl font-black text-indigo-700 shadow-xl">CS</div>
                        <p class="mt-8 text-sm font-semibold uppercase tracking-[0.25em] text-indigo-200">Cahaya Sunnah</p>
                        <h1 class="mt-3 text-4xl font-bold tracking-tight">Administrasi sekolah lebih rapi, cepat, dan aman.</h1>
                        <p class="mt-4 max-w-md text-sm leading-6 text-indigo-100">Kelola siswa, guru, absensi, pelanggaran, laporan, dan backup dari satu panel yang mudah dipakai staf sekolah.</p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/10 p-4 text-sm text-indigo-50 backdrop-blur">
                        Sistem lokal sekolah. Data tetap berada di server sekolah dan dapat di-backup oleh admin.
                    </div>
                </div>
            </section>

            <section class="px-6 py-8 sm:px-10 lg:px-12">
                <div class="mb-8 lg:hidden">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-600 text-lg font-black text-white">CS</div>
                    <p class="mt-4 text-sm font-semibold uppercase tracking-[0.2em] text-indigo-500">Cahaya Sunnah</p>
                </div>
                <slot />
            </section>
        </div>
    </div>
</template>
