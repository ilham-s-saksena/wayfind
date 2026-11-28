<script setup>
import { computed } from 'vue';

const props = defineProps({
    capacity: { type: Number, required: true },
    occupied: { type: Number, required: true },
    available: { type: Number, required: true },
    labels: { type: Object, required: true },
    closed: { type: Boolean, default: false },
    heading: { type: String, default: '' },
    occupancyLabel: { type: String, default: '' },
});

const percentage = computed(() => {
    if (props.capacity <= 0) {
        return 0;
    }

    return Math.min(100, Math.round((props.occupied / props.capacity) * 100));
});

const barTone = computed(() => {
    if (props.closed) {
        return 'bg-[#8B9AAB]';
    }

    if (percentage.value >= 100) {
        return 'bg-[#C43D3D]';
    }

    if (percentage.value >= 75) {
        return 'bg-[#B7791F]';
    }

    return 'bg-[#0759A5]';
});
</script>

<template>
    <div>
        <div class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1">
            <p class="m-0 text-[11px] font-semibold uppercase tracking-widest text-[#718096]">
                {{ heading || `${labels.occupied} / ${labels.capacity}` }}
            </p>
            <p class="m-0 whitespace-nowrap text-[11px] font-semibold tabular-nums text-[#53647A]">
                <span class="text-sm font-bold text-[#102B55]">{{ percentage }}%</span>
                <span v-if="occupancyLabel" class="ml-1 font-normal text-[#718096]">{{ occupancyLabel }}</span>
            </p>
        </div>

        <div
            class="mt-2 h-2.5 overflow-hidden bg-[#EEF2F6]"
            role="progressbar"
            :aria-valuenow="occupied"
            aria-valuemin="0"
            :aria-valuemax="capacity"
            :aria-label="`${labels.occupied} ${occupied} dari ${capacity} slot`"
        >
            <div class="h-full transition-[width] duration-300 motion-reduce:transition-none" :class="barTone" :style="{ width: `${percentage}%` }"></div>
        </div>

        <dl class="mb-0 mt-3 grid grid-cols-3 divide-x divide-[#EDF1F5] border-t border-[#EDF1F5] pt-3">
            <div class="pr-3">
                <dt class="text-[10px] uppercase tracking-wider text-[#718096]">{{ labels.capacity }}</dt>
                <dd class="m-0 mt-0.5 text-lg font-bold leading-none tabular-nums text-[#102B55]">{{ capacity }}</dd>
            </div>
            <div class="px-3">
                <dt class="text-[10px] uppercase tracking-wider text-[#718096]">{{ labels.occupied }}</dt>
                <dd class="m-0 mt-0.5 text-lg font-bold leading-none tabular-nums text-[#102B55]">{{ occupied }}</dd>
            </div>
            <div class="pl-3">
                <dt class="text-[10px] uppercase tracking-wider text-[#718096]">{{ labels.available }}</dt>
                <dd
                    class="m-0 mt-0.5 text-lg font-bold leading-none tabular-nums"
                    :class="closed ? 'text-[#718096]' : available > 0 ? 'text-[#16834A]' : 'text-[#C43D3D]'"
                >{{ available }}</dd>
            </div>
        </dl>
    </div>
</template>
