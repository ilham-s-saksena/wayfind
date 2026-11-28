<script setup>
defineProps({
    name: { type: String, required: true },
    size: { type: String, default: 'h-5 w-5' },
});

const paths = {
    dashboard: ['M3 3h7v9H3z', 'M14 3h7v5h-7z', 'M14 12h7v9h-7z', 'M3 16h7v5H3z'],
    map: ['M14.1 5.6a2 2 0 0 0 1.8 0l3.7-1.9a1 1 0 0 1 1.4.9v12.8a1 1 0 0 1-.6.9l-4.5 2.3a2 2 0 0 1-1.8 0l-4.2-2.1a2 2 0 0 0-.8 0l-3.7 1.8a1 1 0 0 1-1.4-.9V6.6a1 1 0 0 1 .6-.9l4.5-2.3a2 2 0 0 1 1.8 0z', 'M15 5.8v15', 'M9 3.2v15'],
    newspaper: ['M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2z', 'M18 14h-8', 'M15 18h-5', 'M10 6h8v4h-8z'],
    tv: ['m17 2-2 5', 'M4 7h16a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2z', 'M8 7V4h8v3'],
    calendar: ['M8 2v4', 'M16 2v4', 'M3 4h18v18H3z', 'M3 10h18', 'M8 14h.01', 'M12 14h.01', 'M16 14h.01', 'M8 18h.01', 'M12 18h.01', 'M16 18h.01'],
    image: ['M3 3h18v18H3z', 'M9 9a2 2 0 1 1 0 4 2 2 0 0 1 0-4z', 'm21 15-3.1-3.1a2 2 0 0 0-2.8 0L6 21'],
    radio: ['M4.9 19.1C1 15.2 1 8.8 4.9 4.9', 'M7.8 16.2a6 6 0 0 1 0-8.4', 'M12 10a2 2 0 1 1 0 4 2 2 0 0 1 0-4z', 'M16.2 7.8a6 6 0 0 1 0 8.4', 'M19.1 4.9C23 8.8 23 15.2 19.1 19.1'],
    user: ['M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2', 'M12 3a4 4 0 1 1 0 8 4 4 0 0 1 0-8z'],
    briefcase: ['M2 7h20v14H2z', 'M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16'],
    users: ['M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2', 'M9 3a4 4 0 1 1 0 8 4 4 0 0 1 0-8z', 'M22 21v-2a4 4 0 0 0-3-3.9', 'M16 3.1a4 4 0 0 1 0 7.8'],
    file: ['M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7z', 'M14 2v4a2 2 0 0 0 2 2h2', 'M8 13h8', 'M8 17h8', 'M10 9H8'],
    settings: ['M4 21v-7', 'M4 10V3', 'M12 21v-9', 'M12 8V3', 'M20 21v-5', 'M20 12V3', 'M1 14h6', 'M9 8h6', 'M17 16h6'],
    bell: ['M10.3 21a2 2 0 0 0 3.5 0', 'M3.3 15.3A1 1 0 0 0 4 17h16a1 1 0 0 0 .7-1.7C19.4 14 18 12.5 18 8a6 6 0 0 0-12 0c0 4.5-1.4 6-2.7 7.3z'],
    search: ['M19 11a8 8 0 1 1-16 0 8 8 0 0 1 16 0z', 'm21 21-4.3-4.3'],
    menu: ['M4 6h16', 'M4 12h16', 'M4 18h16'],
    close: ['m18 6-12 12', 'm6 6 12 12'],
    chevronDown: ['m6 9 6 6 6-6'],
    chevronRight: ['m9 18 6-6-6-6'],
    logout: ['M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4', 'm16 17 5-5-5-5', 'M21 12H9'],
    external: ['M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6', 'M15 3h6v6', 'M10 14 21 3'],
    arrowRight: ['M5 12h14', 'm12 5 7 7-7 7'],
    plus: ['M5 12h14', 'M12 5v14'],
    eye: ['M2.1 12.3a1 1 0 0 1 0-.7 10.8 10.8 0 0 1 19.8 0 1 1 0 0 1 0 .7 10.8 10.8 0 0 1-19.8 0', 'M12 9a3 3 0 1 1 0 6 3 3 0 0 1 0-6z'],
    eyeOff: ['m15 18-.7-3.3', 'M2 8a10.6 10.6 0 0 0 20 0', 'm20 15-1.7-2.1', 'm4 15 1.7-2.1', 'M9.9 9.9a3 3 0 1 0 4.2 4.2'],
    check: ['m5 12 4 4L19 6'],
    clock: ['M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0z', 'M12 6v6l4 2'],
    trend: ['M22 7 13.5 15.5 8.5 10.5 2 17', 'M16 7h6v6'],
    panelLeft: ['M3 3h18v18H3z', 'M9 3v18'],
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
        <path v-for="(path, index) in paths[name] || paths.dashboard" :key="index" :d="path" />
    </svg>
</template>
