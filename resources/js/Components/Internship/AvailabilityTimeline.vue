<script setup>
import { computed } from 'vue';

const props = defineProps({
    capacity: { type: Number, required: true },
    occupied: { type: Number, required: true },
    available: { type: Number, required: true },
    timeline: { type: Array, default: () => [] },
    labels: { type: Object, required: true },
    variant: { type: String, default: 'default' },
});

const todayCaption = computed(() => (props.available > 0
    ? `${props.available} ${props.labels.slotAvailable}`
    : `${props.occupied} / ${props.capacity} ${props.labels.occupied.toLowerCase()}`));

const events = computed(() => props.timeline.map((event) => ({
    key: event.iso,
    date: event.shortLabel,
    fullDate: event.label,
    increment: `+${event.slots}`,
    cumulative: event.availableAfter,
    caption: `${event.availableAfter} ${props.labels.slotAvailable}`,
})));
</script>

<template>
    <div>
        <div class="relative">
            <div class="absolute bottom-2 left-[5px] top-2 w-px bg-[#DCE3EC]" aria-hidden="true"></div>
            <ol class="relative m-0 list-none space-y-3 p-0">
                <li class="flex gap-3">
                    <span class="mt-1 h-[11px] w-[11px] shrink-0 rounded-full border-2 border-[#0759A5] bg-[#0759A5]" aria-hidden="true"></span>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-baseline justify-between gap-x-3 gap-y-0.5">
                            <p class="m-0 text-[11px] font-semibold uppercase tracking-widest text-[#0759A5]">{{ labels.today }}</p>
                            <p class="m-0 text-[11px] tabular-nums text-[#0759A5]">{{ occupied }} / {{ capacity }}</p>
                        </div>
                        <p class="m-0 mt-0.5 text-xs font-semibold leading-5 text-[#102B55]">{{ todayCaption }}</p>
                    </div>
                </li>

                <li v-for="event in events" :key="event.key" class="flex gap-3">
                    <span class="mt-1 h-[11px] w-[11px] shrink-0 rounded-full border-2 border-[#B9C7D8] bg-white" aria-hidden="true"></span>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-baseline justify-between gap-x-3 gap-y-0.5">
                            <p class="m-0 text-[11px] font-semibold uppercase tracking-widest text-[#53647A]">
                                <time :datetime="event.key">{{ event.date }}</time>
                            </p>
                            <p class="m-0 text-[11px] tabular-nums text-[#718096]">{{ event.cumulative }} / {{ capacity }}</p>
                        </div>
                        <p class="m-0 mt-0.5 text-xs leading-5 text-[#53647A]">
                            {{ event.caption }}
                            <span class="text-[#718096]">({{ event.increment }})</span>
                        </p>
                        <span class="sr-only">{{ event.fullDate }}</span>
                    </div>
                </li>
            </ol>
        </div>

        <p v-if="!events.length" class="m-0 mt-3 border border-dashed border-[#DCE3EC] bg-[#FAFBFD] px-3 py-2.5 text-[11px] leading-4 text-[#718096]">
            {{ labels.noUpcoming }}
        </p>

        <p v-if="variant !== 'compact'" class="m-0 mt-3 border-t border-[#EDF1F5] pt-2.5 text-[11px] leading-4 text-[#718096]">
            {{ labels.disclaimer }}
        </p>
    </div>
</template>
