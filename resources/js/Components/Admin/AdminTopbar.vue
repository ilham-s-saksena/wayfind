<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AdminIcon from '@/Components/Admin/AdminIcon.vue';
import { adminLabels, adminUser } from '@/data/admin';

defineProps({
    title: { type: String, required: true },
    breadcrumb: { type: Array, default: () => [] },
});

defineEmits(['open-menu']);

const accountOpen = ref(false);
const notificationsOpen = ref(false);

const logout = () => router.post(route('logout'));
</script>

<template>
    <header class="sticky top-0 z-30 border-b border-[#DCE3EC] bg-white">
        <div class="flex min-h-[64px] items-center gap-3 px-4 sm:px-6">
            <button
                type="button"
                class="flex h-10 w-10 shrink-0 items-center justify-center border border-[#DCE3EC] text-[#102B55] transition-colors hover:bg-[#F4F8FD] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#1473C9] lg:hidden"
                :aria-label="adminLabels.openMenu"
                @click="$emit('open-menu')"
            >
                <AdminIcon name="menu" size="h-5 w-5" />
            </button>

            <div class="min-w-0 flex-1">
                <nav v-if="breadcrumb.length" aria-label="Breadcrumb" class="hidden items-center gap-1.5 text-[11px] text-[#718096] sm:flex">
                    <template v-for="(crumb, index) in breadcrumb" :key="crumb">
                        <span :class="index === breadcrumb.length - 1 ? 'font-semibold text-[#0759A5]' : ''" :aria-current="index === breadcrumb.length - 1 ? 'page' : undefined">{{ crumb }}</span>
                        <span v-if="index < breadcrumb.length - 1" aria-hidden="true">/</span>
                    </template>
                </nav>
                <h1 class="m-0 truncate text-base font-bold text-[#102B55] sm:text-lg">{{ title }}</h1>
            </div>

            <div class="flex items-center gap-2">
                <span class="hidden min-h-10 w-[240px] items-center gap-2 border border-[#DCE3EC] bg-[#F7F9FC] px-3 text-xs text-[#718096] md:flex" aria-hidden="true">
                    <AdminIcon name="search" size="h-4 w-4 shrink-0" />
                    <span class="truncate">{{ adminLabels.search }}</span>
                    <kbd class="ml-auto shrink-0 border border-[#DCE3EC] bg-white px-1 text-[10px]">⌘K</kbd>
                </span>

                <button
                    type="button"
                    class="flex h-10 w-10 items-center justify-center border border-[#DCE3EC] text-[#53647A] transition-colors hover:bg-[#F4F8FD] hover:text-[#102B55] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#1473C9] md:hidden"
                    :aria-label="adminLabels.search"
                >
                    <AdminIcon name="search" size="h-[18px] w-[18px]" />
                </button>

                <div class="relative">
                    <button
                        type="button"
                        class="relative flex h-10 w-10 items-center justify-center border border-[#DCE3EC] text-[#53647A] transition-colors hover:bg-[#F4F8FD] hover:text-[#102B55] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#1473C9]"
                        :aria-label="adminLabels.notifications"
                        :aria-expanded="notificationsOpen"
                        @click="notificationsOpen = !notificationsOpen; accountOpen = false"
                    >
                        <AdminIcon name="bell" size="h-[18px] w-[18px]" />
                        <span class="absolute right-1.5 top-1.5 h-2 w-2 rounded-full bg-[#C43D3D]" aria-hidden="true"></span>
                    </button>

                    <div v-if="notificationsOpen" class="absolute right-0 z-50 mt-2 w-[260px] border border-[#DCE3EC] bg-white shadow-lg">
                        <div class="flex items-center justify-between border-b border-[#DCE3EC] px-4 py-3">
                            <p class="m-0 text-xs font-bold uppercase tracking-wide text-[#102B55]">{{ adminLabels.notifications }}</p>
                            <button type="button" class="flex h-7 w-7 items-center justify-center text-[#718096] hover:text-[#102B55]" :aria-label="adminLabels.closeMenu" @click="notificationsOpen = false">
                                <AdminIcon name="close" size="h-3.5 w-3.5" />
                            </button>
                        </div>
                        <p class="m-0 px-4 py-6 text-center text-xs leading-5 text-[#718096]">{{ adminLabels.notificationsEmpty }}</p>
                    </div>
                </div>

                <div class="relative">
                    <button
                        type="button"
                        class="flex min-h-10 items-center gap-2 border border-[#DCE3EC] px-2 text-left transition-colors hover:bg-[#F4F8FD] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#1473C9]"
                        :aria-expanded="accountOpen"
                        :aria-label="adminLabels.account"
                        @click="accountOpen = !accountOpen; notificationsOpen = false"
                    >
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center bg-[#102B55] text-[10px] font-bold text-white">{{ adminUser.initials }}</span>
                        <span class="hidden min-w-0 sm:block">
                            <span class="block truncate text-[12px] font-semibold leading-4 text-[#102B55]">{{ adminUser.name }}</span>
                            <span class="block text-[10px] text-[#718096]">{{ adminUser.role }}</span>
                        </span>
                        <AdminIcon name="chevronDown" size="h-3.5 w-3.5 shrink-0 text-[#718096]" />
                    </button>

                    <div v-if="accountOpen" class="absolute right-0 z-50 mt-2 w-56 border border-[#DCE3EC] bg-white shadow-lg">
                        <div class="border-b border-[#DCE3EC] px-4 py-3">
                            <p class="m-0 text-sm font-semibold text-[#14243B]">{{ adminUser.name }}</p>
                            <p class="m-0 text-[11px] text-[#718096]">{{ adminUser.role }}</p>
                        </div>
                        <div class="p-1">
                            <Link :href="route('profile.edit')" class="flex min-h-9 items-center gap-2 px-3 text-xs font-medium text-[#465A72] transition-colors hover:bg-[#F4F8FD] hover:text-[#102B55]">
                                <AdminIcon name="user" size="h-4 w-4" />
                                {{ adminLabels.profile }}
                            </Link>
                            <button
                                type="button"
                                class="flex min-h-9 w-full items-center gap-2 px-3 text-left text-xs font-medium text-[#A02E2E] transition-colors hover:bg-[#FCF3F3]"
                                @click="logout"
                            >
                                <AdminIcon name="logout" size="h-4 w-4" />
                                {{ adminLabels.logout }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
</template>
