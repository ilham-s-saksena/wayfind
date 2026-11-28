<script setup>
defineProps({
    placements: { type: Array, default: () => [] },
    labels: { type: Object, required: true },
    emptyMessage: { type: String, required: true },
    privacyNote: { type: String, required: true },
});
</script>

<template>
    <div>
        <div v-if="placements.length" class="overflow-x-auto">
            <table class="w-full border-collapse text-left text-sm">
                <caption class="sr-only">{{ labels.title }}</caption>
                <thead>
                    <tr class="border-b border-[#DCE3EC] text-[11px] uppercase tracking-widest text-[#718096]">
                        <th scope="col" class="py-2 pr-4 font-semibold">{{ labels.name }}</th>
                        <th scope="col" class="py-2 pr-4 font-semibold">{{ labels.institution }}</th>
                        <th scope="col" class="whitespace-nowrap py-2 font-semibold">{{ labels.period }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EDF1F5]">
                    <tr v-for="placement in placements" :key="placement.id">
                        <td class="whitespace-nowrap py-2.5 pr-4 font-semibold text-[#102B55]">{{ placement.display_name }}</td>
                        <td class="py-2.5 pr-4 text-[#53647A]">{{ placement.institution }}</td>
                        <td class="whitespace-nowrap py-2.5 text-[#53647A]">{{ placement.startLabel }} – {{ placement.endLabel }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <p v-else class="m-0 border border-dashed border-[#DCE3EC] bg-[#FAFBFD] px-4 py-6 text-sm text-[#53647A]">{{ emptyMessage }}</p>

        <p class="m-0 mt-3 text-[11px] leading-4 text-[#718096]">{{ privacyNote }}</p>
    </div>
</template>
