<script setup>
defineProps({
    links: { type: Array, default: () => [] },
    variant: { type: String, default: 'inline' },
});

const paths = {
    youtube: ['M3 8.5a3 3 0 0 1 3-3h12a3 3 0 0 1 3 3v7a3 3 0 0 1-3 3H6a3 3 0 0 1-3-3z', 'm10.5 9 5 3-5 3z'],
    instagram: ['M7 3h10a4 4 0 0 1 4 4v10a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V7a4 4 0 0 1 4-4z', 'M16 12a4 4 0 1 1-8 0 4 4 0 0 1 8 0z', 'M17.5 6.5h.01'],
    tiktok: ['M15 4v9.5a4.5 4.5 0 1 1-4.5-4.5', 'M15 4c.6 2.4 2 3.7 4.5 4'],
    x: ['m4 4 16 16', 'M20 4 4 20'],
    facebook: ['M15 3h3v4h-2.5c-.8 0-1.5.7-1.5 1.5V11H18l-.5 4H14v6h-4v-6H7v-4h3V8a4 4 0 0 1 4-4z'],
};

const labels = {
    youtube: 'YouTube',
    instagram: 'Instagram',
    tiktok: 'TikTok',
    x: 'X',
    facebook: 'Facebook',
};
</script>

<template>
    <ul :class="variant === 'buttons' ? 'm-0 flex list-none flex-wrap gap-2 p-0' : 'm-0 flex list-none items-center gap-3 p-0'">
        <li v-for="link in links" :key="link.platform">
            <a
                :href="link.href"
                :aria-label="link.label || labels[link.platform] || link.platform"
                :class="variant === 'buttons'
                    ? 'inline-flex h-9 w-9 items-center justify-center border border-[#547097] text-white transition-colors hover:border-white hover:bg-white/10'
                    : 'flex h-6 w-6 items-center justify-center text-[#CBDDEE] transition-colors hover:text-white'"
            >
                <svg viewBox="0 0 24 24" class="h-4 w-4 fill-none stroke-current" aria-hidden="true">
                    <path
                        v-for="(path, index) in paths[link.platform] || paths.x"
                        :key="index"
                        :d="path"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="1.6"
                    />
                </svg>
            </a>
        </li>
    </ul>
</template>
