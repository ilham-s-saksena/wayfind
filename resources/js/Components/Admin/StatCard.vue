<script setup>
import AdminIcon from '@/Components/Admin/AdminIcon.vue';

defineProps({
    stat: { type: Object, required: true },
});
</script>

<template>
    <div class="border border-[#DCE3EC] bg-white p-4">
        <div class="flex items-start justify-between gap-3">
            <p class="m-0 text-[11px] font-semibold uppercase tracking-widest text-[#718096]">{{ stat.label }}</p>
            <span class="flex h-8 w-8 shrink-0 items-center justify-center bg-[#E8F1FB] text-[#0759A5]">
                <AdminIcon :name="stat.icon" size="h-4 w-4" />
            </span>
        </div>
        <p class="m-0 mt-2 flex items-baseline gap-1.5">
            <span class="text-3xl font-bold tabular-nums tracking-tight text-[#102B55]">{{ stat.value }}</span>
            <span class="text-xs text-[#718096]">{{ stat.unit }}</span>
        </p>
        <p v-if="stat.trend" class="m-0 mt-2 border-t border-[#EDF1F5] pt-2 text-[11px] text-[#53647A]">{{ stat.trend }}</p>
    </div>
</template>
