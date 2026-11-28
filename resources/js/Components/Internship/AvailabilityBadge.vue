<script setup>
import { computed } from 'vue';
import InternshipIcon from '@/Components/Internship/InternshipIcon.vue';

const props = defineProps({
    status: { type: String, required: true },
    label: { type: String, required: true },
    size: { type: String, default: 'default' },
    showIcon: { type: Boolean, default: false },
});

const styles = {
    available: 'border-[#16834A]/35 bg-[#F1F8F4] text-[#116A3D]',
    limited: 'border-[#B7791F]/35 bg-[#FCF7EC] text-[#8A5A12]',
    full: 'border-[#C43D3D]/35 bg-[#FCF3F3] text-[#A02E2E]',
    closed: 'border-[#DCE3EC] bg-[#EEF2F6] text-[#53647A]',
};

const icons = {
    available: 'check',
    limited: 'alert',
    full: 'alert',
    closed: 'closed',
};

const iconName = computed(() => icons[props.status] || icons.closed);
</script>

<template>
    <span
        class="inline-flex items-center gap-1.5 whitespace-nowrap border font-semibold uppercase tracking-wide"
        :class="[
            styles[status] || styles.closed,
            size === 'small' ? 'px-2 py-0.5 text-[10px]' : 'px-2.5 py-1 text-[11px]',
        ]"
    >
        <InternshipIcon v-if="showIcon" :name="iconName" size="h-3.5 w-3.5 shrink-0" />
        <span v-else class="h-1.5 w-1.5 rounded-full bg-current" aria-hidden="true"></span>
        {{ label }}
    </span>
</template>
