<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

defineProps<{
    links: Array<{ url: string | null; label: string; active: boolean }>;
}>();
</script>

<template>
    <div class="flex flex-wrap gap-2">
        <template v-for="link in links" :key="link.label">
            <Link
                v-if="link.url"
                :href="link.url"
                class="rounded-xl border px-3 py-1.5 text-sm font-semibold transition"
                :class="link.active ? 'border-indigo-600 bg-indigo-600 text-white shadow-sm shadow-indigo-200' : 'border-slate-200 bg-white text-slate-600 hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700'"
                v-html="link.label"
            />
            <span v-else class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-1.5 text-sm text-slate-400" v-html="link.label" />
        </template>
    </div>
</template>
