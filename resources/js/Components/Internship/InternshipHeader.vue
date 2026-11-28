<script setup>
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import SocialLinks from '@/Components/Landing/SocialLinks.vue';

defineProps({
    brand: { type: String, required: true },
    navigation: { type: Array, default: () => [] },
    utilityLinks: { type: Array, default: () => [] },
    labels: { type: Object, required: true },
    activeHref: { type: String, default: '' },
    homeHref: { type: String, default: '/' },
    liveHref: { type: String, default: '/#siaran-langsung' },
    socialLinks: { type: Array, default: () => [] }
});

const isMenuOpen = ref(false);
const isActive = (item, activeHref) => activeHref && (item.href === activeHref || activeHref.startsWith(`${item.href}/`));
</script>

<template>
    <div class="bg-[#102B55] text-white">
        <div class="mx-auto flex min-h-8 w-[calc(100%-2rem)] max-w-[1328px] items-center justify-between gap-4 text-xs">
            <span>{{ labels.utilityTitle }}</span>
            <div class="flex items-center gap-4">
                <nav aria-label="Navigasi informasi" class="hidden items-center gap-5 sm:flex">
                    <a v-for="link in utilityLinks" :key="link.href" :href="link.href" class="transition-opacity hover:opacity-75">{{ link.label }}</a>
                </nav>
                <div v-if="socialLinks.length" class="hidden border-l border-[#2C4A73] pl-4 md:block">
                    <SocialLinks :links="socialLinks" />
                </div>
                <a href="#berita" class="flex h-8 w-8 items-center justify-center border-l border-[#2C4A73] pl-3 transition-opacity hover:opacity-75" aria-label="Cari berita">
                    <svg viewBox="0 0 24 24" class="h-4 w-4 fill-none stroke-current" aria-hidden="true"><circle cx="11" cy="11" r="7" stroke-width="1.8"/><path d="m16.5 16.5 4 4" stroke-linecap="round" stroke-width="1.8"/></svg>
                </a>
            </div>
        </div>
    </div>

    <header class="relative z-40 border-b border-[#DCE3EC] bg-white">
        <div class="mx-auto flex min-h-[76px] w-[calc(100%-2rem)] max-w-[1328px] items-center justify-between gap-5">
            <Link :href="homeHref" class="flex items-center gap-3 text-sm font-bold uppercase text-[#102B55]" aria-label="TVRI Kalimantan Barat, beranda" @click="isMenuOpen = false">
                <img :src="brand" alt="TVRI" class="block h-auto w-[72px]" />
                <span class="border-l border-[#DCE3EC] pl-3">Kalimantan Barat</span>
            </Link>

            <button
                type="button"
                class="inline-flex h-11 w-11 items-center justify-center rounded-md border border-[#DCE3EC] text-[#102B55] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#1473C9] md:hidden"
                :aria-expanded="isMenuOpen"
                aria-controls="internship-navigation"
                aria-label="Menu navigasi"
                @click="isMenuOpen = !isMenuOpen"
            >
                <svg viewBox="0 0 24 24" class="h-6 w-6 fill-none stroke-current" aria-hidden="true">
                    <path v-if="!isMenuOpen" d="M4 7h16M4 12h16M4 17h16" stroke-linecap="round" stroke-width="1.8" />
                    <path v-else d="m6 6 12 12M18 6 6 18" stroke-linecap="round" stroke-width="1.8" />
                </svg>
            </button>

            <nav
                id="internship-navigation"
                aria-label="Navigasi utama"
                class="absolute left-0 right-0 top-full hidden flex-col border-b border-[#DCE3EC] bg-white px-4 pb-4 shadow-sm md:static md:flex md:h-[76px] md:flex-row md:items-center md:gap-6 md:border-0 md:p-0 md:shadow-none"
                :class="{ '!flex': isMenuOpen }"
            >
                <template v-for="item in navigation" :key="item.href">
                    <span
                        v-if="isActive(item, activeHref)"
                        class="flex min-h-11 items-center border-b border-[#DCE3EC] text-sm font-semibold text-[#0759A5] md:min-h-0 md:h-full md:border-b-[3px] md:border-[#0759A5]"
                        aria-current="page"
                    >
                        {{ item.label }}
                    </span>
                    <Link
                        v-else
                        :href="item.href"
                        class="flex min-h-11 items-center border-b border-[#DCE3EC] text-sm font-semibold text-[#263C59] transition-colors hover:text-[#0759A5] md:min-h-0 md:h-full md:border-b-[3px] md:border-transparent md:hover:border-[#0759A5]"
                        @click="isMenuOpen = false"
                    >
                        {{ item.label }}
                    </Link>
                </template>

                <Link
                    :href="liveHref"
                    class="inline-flex min-h-11 items-center justify-center gap-2 self-start rounded-md bg-[#102B55] px-4 text-sm font-semibold text-white transition-colors hover:bg-[#0759A5] md:ml-1 md:self-center"
                    @click="isMenuOpen = false"
                >
                    <svg viewBox="0 0 20 20" class="h-4 w-4 fill-current" aria-hidden="true">
                        <path d="m7 4.5 8 5.5-8 5.5z" />
                    </svg>
                    {{ labels.live }}
                </Link>
            </nav>
        </div>
    </header>
</template>
