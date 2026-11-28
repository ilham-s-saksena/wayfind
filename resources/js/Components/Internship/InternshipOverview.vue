<script setup>
defineProps({
    totals: { type: Object, required: true },
    labels: { type: Object, required: true },
    heading: { type: Object, required: true },
    note: { type: String, required: true },
});

const cards = [
    { key: 'divisions', labelKey: 'divisions', noteKey: 'divisionsNote', accent: 'border-l-[#0759A5]' },
    { key: 'capacity', labelKey: 'capacity', noteKey: 'capacityNote', accent: 'border-l-[#153B70]' },
    { key: 'occupied', labelKey: 'occupied', noteKey: 'occupiedNote', accent: 'border-l-[#B7791F]' },
    { key: 'available', labelKey: 'available', noteKey: 'availableNote', accent: 'border-l-[#16834A]' },
];
</script>

<template>
    <section aria-labelledby="internship-overview-title" class="border-b border-[#DCE3EC] bg-[#F7F9FC]">
        <div class="mx-auto w-[calc(100%-2rem)] max-w-[1328px] py-8 md:py-10">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="mb-1.5 text-[11px] font-semibold uppercase tracking-[0.18em] text-[#0759A5]">{{ heading.eyebrow }}</p>
                    <h2 id="internship-overview-title" class="m-0 text-2xl font-bold tracking-tight text-[#102B55]">{{ heading.title }}</h2>
                </div>
                <p class="m-0 max-w-[430px] text-xs leading-5 text-[#718096]">{{ note }}</p>
            </div>

            <dl class="mb-0 mt-6 grid grid-cols-2 gap-3 md:grid-cols-4 md:gap-4">
                <div v-for="card in cards" :key="card.key" class="border border-[#DCE3EC] border-l-2 bg-white px-4 py-4" :class="card.accent">
                    <dt class="text-[11px] font-semibold uppercase tracking-widest text-[#718096]">{{ labels[card.labelKey] }}</dt>
                    <dd class="m-0 mt-1 text-3xl font-bold tabular-nums tracking-tight text-[#102B55]">{{ totals[card.key] }}</dd>
                    <p class="mb-0 mt-1 text-[11px] leading-4 text-[#718096]">{{ labels[card.noteKey] }}</p>
                </div>
            </dl>
        </div>
    </section>
</template>
