<script setup>
import DivisionCard from '@/Components/Internship/DivisionCard.vue';

defineProps({
    divisions: { type: Array, default: () => [] },
    labels: { type: Object, required: true },
    empty: { type: Object, required: true },
});
</script>

<template>
    <div v-if="divisions.length" class="grid gap-5 md:grid-cols-2">
        <DivisionCard v-for="division in divisions" :key="division.id" :division="division" :labels="labels" />
    </div>

    <div v-else class="border border-dashed border-[#CBD7E4] bg-[#FAFBFD] px-6 py-14 text-center">
        <svg viewBox="0 0 24 24" class="mx-auto h-8 w-8 fill-none stroke-[#718096]" aria-hidden="true">
            <path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18M6 12H4a2 2 0 0 0-2 2v8h20v-6a2 2 0 0 0-2-2h-2" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" />
        </svg>
        <h3 class="mb-0 mt-3 text-lg font-bold text-[#102B55]">{{ empty.title }}</h3>
        <p class="mx-auto mb-0 mt-2 max-w-md text-sm leading-relaxed text-[#53647A]">{{ empty.description }}</p>
    </div>
</template>
