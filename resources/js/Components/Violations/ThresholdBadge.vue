<script setup lang="ts">
const props = defineProps<{ points: number; thresholds: Array<{ points: number; label: string }> }>();
const threshold = [...props.thresholds].reverse().find((item) => props.points >= item.points);
</script>

<template>
    <span class="rounded-full px-2 py-1 text-xs font-medium" :class="threshold ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-700'">
        {{ points }} poin<span v-if="threshold"> · {{ threshold.label }}</span>
    </span>
</template>
