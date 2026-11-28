<script setup>
defineProps({
    name: { type: String, required: true },
    size: { type: String, default: 'h-5 w-5' },
});

const paths = {
    broadcast: [
        'M8 21h8',
        'M12 21V11',
        'M8.6 11 12 4l3.4 7',
        'M5.6 9.4a7 7 0 0 1 0-4.8',
        'M18.4 9.4a7 7 0 0 0 0-4.8',
        'M12 8.6a1.4 1.4 0 1 0 0 2.8 1.4 1.4 0 0 0 0-2.8',
    ],
    production: [
        'M20.2 6 3 11l-.9-2.4c-.3-1.1.3-2.2 1.3-2.5l13.5-4c1.1-.3 2.2.3 2.5 1.3Z',
        'm6.2 5.3 3.1 3.9',
        'm12.4 3.4 3.1 4',
        'M3 11h18v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Z',
    ],
    news: [
        'M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2z',
        'M18 14h-8',
        'M15 18h-5',
        'M10 6h8v4h-8z',
    ],
    multimedia: [
        'M3 4h18a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1z',
        'M8 20h8',
        'M12 16v4',
    ],
    administration: [
        'M9 2h6a1 1 0 0 1 1 1v2H8V3a1 1 0 0 1 1-1z',
        'M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2',
        'M8 11h8',
        'M8 15h6',
    ],
    program: [
        'M9 18h6',
        'M10 22h4',
        'M12 2a7 7 0 0 0-4 12.7V17h8v-2.3A7 7 0 0 0 12 2z',
    ],
    briefcase: [
        'M2 7h20v14H2z',
        'M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16',
    ],
    calendar: [
        'M8 2v4',
        'M16 2v4',
        'M3 4h18v18H3z',
        'M3 10h18',
        'M8 14h.01',
        'M12 14h.01',
        'M16 14h.01',
        'M8 18h.01',
        'M12 18h.01',
        'M16 18h.01',
    ],
    chevronDown: ['m6 9 6 6 6-6'],
    arrowRight: ['M5 12h14', 'm12 5 7 7-7 7'],
    check: ['m5 12 4 4L19 6'],
    alert: [
        'M12 9v4',
        'M12 17h.01',
        'M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z',
    ],
    clock: ['M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0z', 'M12 6v6l4 2'],
    closed: ['M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0z', 'M8 12h8'],
};
</script>

<template>
    <svg
        xmlns="http://www.w3.org/2000/svg"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="1.7"
        stroke-linecap="round"
        stroke-linejoin="round"
        :class="size"
        aria-hidden="true"
        focusable="false"
    >
        <path v-for="(path, index) in paths[name] || paths.briefcase" :key="index" :d="path" />
    </svg>
</template>
