<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const flash = computed(() => page.props.flash as { success?: string; error?: string });
</script>

<template>
    <div v-if="flash.success || flash.error" class="mx-auto mt-4 max-w-7xl px-4 sm:px-6 lg:px-8">
        <div v-if="flash.success" class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 shadow-sm">
            {{ flash.success }}
        </div>
        <div v-if="flash.error" class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800 shadow-sm">
            {{ flash.error }}
        </div>
    </div>
</template>
