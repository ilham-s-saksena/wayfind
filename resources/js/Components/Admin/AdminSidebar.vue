<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import AdminIcon from '@/Components/Admin/AdminIcon.vue';
import { adminBrand, adminLabels, adminNavigation } from '@/data/admin';

defineProps({
    open: { type: Boolean, default: false },
});

defineEmits(['close']);

const page = usePage();

const currentPath = computed(() => {
    const url = page.url || '/';

    return url.split('?')[0].replace(/\/+$/, '') || '/';
});

const isActive = (item) => {
    if (!item.href) {
        return false;
    }

    const matches = (value) => {
        const path = value.replace(/\/+$/, '') || '/';

        return currentPath.value === path || currentPath.value.startsWith(`${path}/`);
    };

    return matches(item.href) || (item.also || []).some(matches);
};
</script>

<template>
    <div
        v-if="open"
        class="fixed inset-0 z-40 bg-[#0C254B]/60 lg:hidden"
        aria-hidden="true"
        @click="$emit('close')"
    ></div>

    <aside
        class="fixed inset-y-0 left-0 z-50 flex w-[272px] flex-col border-r border-[#24406A] bg-[#102B55] text-white transition-transform duration-200 motion-reduce:transition-none lg:translate-x-0"
        :class="open ? 'translate-x-0' : '-translate-x-full'"
        aria-label="Navigasi panel admin"
    >
        <div class="flex items-center justify-between gap-3 border-b border-[#24406A] px-4 py-4">
            <Link :href="adminBrand.homeHref" class="flex min-w-0 items-center gap-3" @click="$emit('close')">
                <span class="flex shrink-0 items-center bg-white px-2 py-1.5">
                    <img :src="adminBrand.logo" alt="TVRI" class="block h-7 w-auto" />
                </span>
                <span class="min-w-0">
                    <span class="block truncate text-[13px] font-bold leading-4 text-white">{{ adminBrand.name }}</span>
                    <span class="mt-1 block text-[9px] font-semibold uppercase tracking-[0.18em] text-[#9CC4EA]">{{ adminBrand.panelLabel }}</span>
                </span>
            </Link>

            <button
                type="button"
                class="flex h-9 w-9 shrink-0 items-center justify-center border border-[#3C597F] text-[#CBDDEE] transition-colors hover:bg-white/10 hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-white lg:hidden"
                :aria-label="adminLabels.closeMenu"
                @click="$emit('close')"
            >
                <AdminIcon name="close" size="h-4 w-4" />
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto px-3 py-4">
            <div v-for="group in adminNavigation" :key="group.label" class="mb-5 last:mb-0">
                <p class="mb-2 px-2 text-[10px] font-semibold uppercase tracking-[0.16em] text-[#8FA9C6]">{{ group.label }}</p>
                <ul class="m-0 list-none space-y-0.5 p-0">
                    <li v-for="item in group.items" :key="item.label">
                        <Link
                            v-if="item.href"
                            :href="item.href"
                            class="flex min-h-10 items-center gap-2.5 rounded-md px-2.5 text-[13px] font-medium transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-white"
                            :class="isActive(item) ? 'bg-[#0759A5] text-white' : 'text-[#C6D8EA] hover:bg-white/10 hover:text-white'"
                            :aria-current="isActive(item) ? 'page' : undefined"
                            @click="$emit('close')"
                        >
                            <AdminIcon :name="item.icon" size="h-[18px] w-[18px] shrink-0" />
                            <span class="truncate">{{ item.label }}</span>
                        </Link>

                        <span
                            v-else
                            class="flex min-h-10 cursor-not-allowed items-center gap-2.5 rounded-md px-2.5 text-[13px] font-medium text-[#8FA9C6]"
                            :title="adminLabels.comingSoonTitle"
                            aria-disabled="true"
                        >
                            <AdminIcon :name="item.icon" size="h-[18px] w-[18px] shrink-0" />
                            <span class="truncate">{{ item.label }}</span>
                            <span class="ml-auto h-1.5 w-1.5 shrink-0 rounded-full bg-[#5F7EA5]" :title="adminLabels.comingSoon" aria-hidden="true"></span>
                            <span class="sr-only">{{ adminLabels.comingSoon }}</span>
                        </span>
                    </li>
                </ul>
            </div>
        </nav>

        <div class="border-t border-[#24406A] px-4 py-2.5">
            <p class="m-0 flex items-center gap-1.5 text-[10px] leading-4 text-[#8FA9C6]">
                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-[#5F7EA5]" aria-hidden="true"></span>
                {{ adminLabels.comingSoonLegend }}
            </p>
        </div>

        <div class="border-t border-[#24406A] px-3 py-3">
            <Link
                :href="adminBrand.homeHref"
                class="flex min-h-10 items-center justify-between gap-2 rounded-md px-2.5 text-[12px] font-medium text-[#C6D8EA] transition-colors hover:bg-white/10 hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-white"
            >
                <span class="flex items-center gap-2.5">
                    <AdminIcon name="external" size="h-[16px] w-[16px]" />
                    {{ adminLabels.viewPublicSite }}
                </span>
                <span aria-hidden="true">↗</span>
            </Link>
        </div>
    </aside>
</template>
