<script setup>
import { computed, ref, useId } from 'vue';
import { Link } from '@inertiajs/vue3';
import AvailabilityBadge from '@/Components/Internship/AvailabilityBadge.vue';
import CapacityIndicator from '@/Components/Internship/CapacityIndicator.vue';
import AvailabilityTimeline from '@/Components/Internship/AvailabilityTimeline.vue';
import InternshipIcon from '@/Components/Internship/InternshipIcon.vue';

const props = defineProps({
    division: { type: Object, required: true },
    labels: { type: Object, required: true },
});

const expanded = ref(false);
const panelId = `division-schedule-${useId()}`;

const isClosed = computed(() => props.division.availability === 'closed');

const capacityLabels = computed(() => ({
    capacity: props.labels.capacity,
    occupied: props.labels.occupied,
    available: props.labels.available,
}));

const timelineLabels = computed(() => ({
    today: props.labels.today,
    available: props.labels.available,
    occupied: props.labels.occupied,
    additionalExpected: props.labels.additionalExpected,
    slotAvailable: props.labels.slotAvailable,
    slotExpected: props.labels.slotExpected,
    noUpcoming: props.labels.noUpcoming,
    disclaimer: props.labels.disclaimer,
}));

const nextAvailability = computed(() => props.division.nextAvailability);
</script>

<template>
    <article class="flex h-full flex-col overflow-hidden rounded-lg border border-[#DCE3EC] bg-white shadow-[0_2px_10px_rgb(16_43_85_/_6%)]">
        <header class="relative overflow-hidden bg-gradient-to-br from-[#102B55] via-[#0F3A70] to-[#0759A5] px-5 pb-5 pt-4 text-white">
            <img
                src="/images/footer-background.png"
                alt=""
                aria-hidden="true"
                class="pointer-events-none absolute inset-0 h-full w-full object-cover"
            />

            <div class="relative flex items-start justify-between gap-3">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-white/15 text-white ring-1 ring-inset ring-white/25">
                    <InternshipIcon :name="division.icon || 'briefcase'" size="h-[22px] w-[22px]" />
                </span>

                <AvailabilityBadge
                    :status="division.availability"
                    :label="division.statusLabel"
                    size="small"
                    show-icon
                />
            </div>

            <p class="relative m-0 mt-4 text-[10px] font-semibold uppercase tracking-[0.16em] text-[#A9C8E8]">
                {{ division.category }}
            </p>
            <h3 class="relative m-0 mt-1 text-xl font-bold leading-snug tracking-tight text-white">
                <Link
                    :href="`/magang/${division.slug}`"
                    class="transition-colors hover:text-[#D7E8FA] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
                >
                    {{ division.name }}
                </Link>
            </h3>
        </header>

        <div class="flex flex-1 flex-col p-5">
            <p class="m-0 text-sm leading-relaxed text-[#53647A]">{{ division.summary }}</p>

            <div class="mt-5">
                <CapacityIndicator
                    :capacity="division.capacity"
                    :occupied="division.occupied"
                    :available="division.available"
                    :labels="capacityLabels"
                    :closed="isClosed"
                    :heading="labels.capacityHeading"
                    :occupancy-label="labels.occupancyLabel"
                />
            </div>

            <div class="mt-auto pt-4">
                <button
                    type="button"
                    class="flex min-h-11 w-full items-center gap-2 rounded-md border border-[#D5E3F1] bg-[#F4F8FD] px-3 py-2 text-left transition-colors hover:border-[#A9C8E8] hover:bg-[#E8F1FB] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1473C9]"
                    :aria-expanded="expanded"
                    :aria-controls="panelId"
                    @click="expanded = !expanded"
                >
                    <InternshipIcon name="calendar" size="h-4 w-4 shrink-0 text-[#0759A5]" />

                    <span class="min-w-0 flex-1 text-xs font-semibold text-[#0759A5]">
                        {{ expanded ? labels.scheduleToggleHide : labels.scheduleToggle }}
                    </span>

                    <span
                        v-if="nextAvailability && !expanded"
                        class="hidden shrink-0 text-[11px] text-[#53647A] sm:inline"
                    >
                        {{ nextAvailability.shortLabel }}
                        <span class="text-[#718096]">· {{ nextAvailability.slots }} {{ labels.slot }}</span>
                    </span>
                    <span v-else-if="!expanded && isClosed" class="hidden shrink-0 text-[11px] text-[#718096] sm:inline">
                        {{ labels.notScheduled }}
                    </span>

                    <InternshipIcon
                        name="chevronDown"
                        size="h-4 w-4 shrink-0 text-[#0759A5] transition-transform duration-200 motion-reduce:transition-none"
                        :class="expanded ? 'rotate-180' : ''"
                    />
                </button>

                <div
                    :id="panelId"
                    class="grid transition-[grid-template-rows] duration-200 ease-out motion-reduce:transition-none"
                    :class="expanded ? 'grid-rows-[1fr]' : 'grid-rows-[0fr]'"
                    :aria-hidden="!expanded"
                    :inert="expanded ? undefined : ''"
                >
                    <div class="overflow-hidden">
                        <div class="pt-3">
                            <p class="mb-2 text-[10px] font-semibold uppercase tracking-widest text-[#718096]">
                                {{ labels.upcoming }}
                            </p>
                            <AvailabilityTimeline
                                v-if="!isClosed"
                                :capacity="division.capacity"
                                :occupied="division.occupied"
                                :available="division.available"
                                :timeline="division.timeline"
                                :labels="timelineLabels"
                                variant="compact"
                            />
                            <p v-else class="m-0 border border-dashed border-[#DCE3EC] bg-[#FAFBFD] px-3 py-2.5 text-xs leading-5 text-[#53647A]">
                                {{ division.closedNote }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-between gap-2 border-t border-[#DCE3EC] px-5 py-2.5">
            <Link
                :href="`/magang/${division.slug}`"
                class="group inline-flex min-h-11 items-center gap-2 text-sm font-semibold text-[#0759A5] transition-colors hover:text-[#102B55] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1473C9]"
                :aria-label="`${labels.detail}: ${division.name}`"
            >
                {{ labels.detail }}
                <InternshipIcon
                    name="arrowRight"
                    size="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5 motion-reduce:group-hover:translate-x-0"
                />
            </Link>

            <Link
                v-if="division.isAccepting"
                :href="`/magang/${division.slug}/daftar`"
                class="inline-flex min-h-10 items-center gap-1.5 bg-[#0759A5] px-3 text-xs font-semibold text-white transition-colors hover:bg-[#102B55] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1473C9]"
                :aria-label="`${labels.apply}: ${division.name}`"
            >
                {{ labels.apply }}
                <InternshipIcon name="arrowRight" size="h-3.5 w-3.5" />
            </Link>
            <span v-else class="text-[11px] font-semibold text-[#718096]">{{ labels.applyClosed }}</span>
        </div>
    </article>
</template>
