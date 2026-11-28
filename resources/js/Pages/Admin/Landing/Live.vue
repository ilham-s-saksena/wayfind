<script setup>
import { useForm } from '@inertiajs/vue3';
import LandingPageShell from '@/Components/Admin/Landing/LandingPageShell.vue';
import ImageField from '@/Components/Admin/Landing/ImageField.vue';

const props = defineProps({
    section: { type: Object, default: null },
    meta: { type: Object, default: () => ({}) },
});

const form = useForm({
    title: props.section?.title ?? '',
    description: props.section?.description ?? '',
    status: props.meta?.status ?? '',
    stream_url: props.meta?.stream_url ?? '',
    action_label: props.meta?.action_label ?? '',
    availability_note: props.meta?.availability_note ?? '',
    image_alt: props.meta?.image_alt ?? '',
    image: null,
    is_active: props.section?.is_active ?? true,
});

const submit = () => {
    form
        .transform((data) => {
            const { image, image_alt, is_active, title, description, status, stream_url, action_label, availability_note } = data;

            return {
                title,
                description,
                is_active,
                image_alt,
                meta: { status, stream_url, action_label, availability_note },
                image,
            };
        })
        .put('/admin/landing/sections/live', { preserveScroll: true, forceFormData: true });
};
</script>

<template>
    <LandingPageShell title="Live Streaming" description="Kelola panel siaran langsung pada beranda, termasuk status dan tautan stream.">
        <form class="max-w-2xl space-y-4 border border-[#DCE3EC] bg-white p-4" @submit.prevent="submit">
            <label class="block">
                <span class="mb-1 block text-xs font-semibold text-[#102B55]">Judul panel</span>
                <input v-model="form.title" type="text" class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
                <span v-if="form.errors.title" class="mt-1 block text-xs text-[#C43D3D]">{{ form.errors.title }}</span>
            </label>

            <label class="block">
                <span class="mb-1 block text-xs font-semibold text-[#102B55]">Deskripsi</span>
                <textarea v-model="form.description" rows="3" class="w-full border border-[#DCE3EC] px-3 py-2 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]" />
            </label>

            <div class="grid gap-3 sm:grid-cols-2">
                <label class="block">
                    <span class="mb-1 block text-xs font-semibold text-[#102B55]">Status</span>
                    <input v-model="form.status" type="text" placeholder="Segera hadir" class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
                </label>
                <label class="block">
                    <span class="mb-1 block text-xs font-semibold text-[#102B55]">Label tombol</span>
                    <input v-model="form.action_label" type="text" placeholder="Tonton Sekarang" class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
                </label>
            </div>

            <label class="block">
                <span class="mb-1 block text-xs font-semibold text-[#102B55]">Tautan siaran</span>
                <input v-model="form.stream_url" type="url" placeholder="https://" class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
                <span class="mt-1 block text-[11px] text-[#718096]">Kosongkan jika stream belum tersedia. Panel akan menampilkan tombol nonaktif.</span>
                <span v-if="form.errors['meta.stream_url']" class="mt-1 block text-xs text-[#C43D3D]">{{ form.errors['meta.stream_url'] }}</span>
            </label>

            <label class="block">
                <span class="mb-1 block text-xs font-semibold text-[#102B55]">Catatan ketersediaan</span>
                <textarea v-model="form.availability_note" rows="2" class="w-full border border-[#DCE3EC] px-3 py-2 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]" />
            </label>

            <label class="block">
                <span class="mb-1 block text-xs font-semibold text-[#102B55]">Alt teks gambar</span>
                <input v-model="form.image_alt" type="text" class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
            </label>

            <ImageField v-model="form.image" :current-path="meta?.image_path ?? ''" label="Gambar panel" :error="form.errors.image" />

            <label class="flex items-center gap-2 text-xs text-[#53647A]">
                <input v-model="form.is_active" type="checkbox" class="rounded border-[#CBD7E4] text-[#0759A5] focus:ring-[#0759A5]">
                Tampilkan bagian ini
            </label>

            <button type="submit" class="inline-flex min-h-11 w-full items-center justify-center bg-[#0759A5] px-4 text-sm font-semibold text-white hover:bg-[#102B55] disabled:opacity-60" :disabled="form.processing">
                {{ form.processing ? 'Menyimpan…' : 'Simpan' }}
            </button>
        </form>
    </LandingPageShell>
</template>
