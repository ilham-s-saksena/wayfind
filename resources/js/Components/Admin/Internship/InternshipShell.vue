<script setup>
import { Head } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import AdminIcon from '@/Components/Admin/AdminIcon.vue';

defineProps({
    title: { type: String, required: true },
    description: { type: String, default: '' },
    backHref: { type: String, default: '/admin/internship' },
    backLabel: { type: String, default: 'Program Magang' },
});
</script>

<template>
    <Head :title="`${title} · Magang`" />

    <AuthenticatedLayout>
        <div class="mx-auto max-w-[1328px] px-4 py-6 sm:px-6 lg:py-8">
            <div class="mb-5 flex flex-wrap items-end justify-between gap-3 border-b border-[#DCE3EC] pb-4">
                <div class="min-w-0">
                    <p class="mb-1 text-[11px] font-semibold uppercase tracking-[0.16em] text-[#0759A5]">Program Magang</p>
                    <h2 class="m-0 text-xl font-bold tracking-tight text-[#102B55] md:text-2xl">{{ title }}</h2>
                    <p v-if="description" class="mb-0 mt-1 max-w-[640px] text-sm leading-relaxed text-[#53647A]">{{ description }}</p>
                </div>
                <div class="flex shrink-0 items-center gap-2">
                    <slot name="actions" />
                    <a
                        :href="backHref"
                        class="inline-flex min-h-10 items-center gap-2 border border-[#CBD7E4] bg-white px-3 text-xs font-semibold text-[#0759A5] transition-colors hover:border-[#0759A5] hover:bg-[#E8F1FB] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1473C9]"
                    >
                        <AdminIcon name="chevronRight" size="h-3.5 w-3.5 rotate-180" />
                        {{ backLabel }}
                    </a>
                </div>
            </div>

            <div v-if="$page.props.flash?.success" class="mb-5 border-l-2 border-[#16834A] bg-[#F1F8F4] px-4 py-3 text-sm font-medium text-[#116A3D]" role="status">
                {{ $page.props.flash.success }}
            </div>
            <div v-if="$page.props.flash?.error" class="mb-5 border-l-2 border-[#C43D3D] bg-[#FCF3F3] px-4 py-3 text-sm font-medium text-[#A02E2E]" role="alert">
                {{ $page.props.flash.error }}
            </div>
            <div v-if="$page.props.errors?.status" class="mb-5 border-l-2 border-[#C43D3D] bg-[#FCF3F3] px-4 py-3 text-sm font-medium text-[#A02E2E]" role="alert">
                {{ $page.props.errors.status }}
            </div>

            <slot />
        </div>
    </AuthenticatedLayout>
</template>
