<script setup>
import { useForm } from '@inertiajs/vue3';
import InternshipShell from '@/Components/Admin/Internship/InternshipShell.vue';

const props = defineProps({
    section: { type: Object, default: null },
});

const form = useForm({
    eyebrow: props.section?.eyebrow ?? '',
    title: props.section?.title ?? '',
    description: props.section?.description ?? '',
    more_label: props.section?.more_label ?? '',
    more_href: props.section?.more_href ?? '',
    is_active: props.section?.is_active ?? true,
});

const submit = () => {
    if (! props.section) return;

    form.put(`/admin/landing/sections/${props.section.id}`, { preserveScroll: true });
};
</script>

<template>
    <InternshipShell title="Pengaturan Halaman" description="Atur teks bagian Program Magang yang tampil pada halaman utama." back-href="/admin/internship" back-label="Manajemen Magang">
        <form v-if="section" class="max-w-2xl space-y-4 border border-[#DCE3EC] bg-white p-4" @submit.prevent="submit">
            <p class="m-0 border-l-2 border-[#1769AA] bg-[#EEF5FB] px-3 py-2 text-xs leading-5 text-[#1769AA]">
                Bagian ini tampil pada strip "Layanan publik" di halaman utama. Header dan footer situs dikelola melalui menu Identitas & Navigasi.
            </p>

            <label class="block">
                <span class="mb-1 block text-xs font-semibold text-[#102B55]">Eyebrow</span>
                <input v-model="form.eyebrow" type="text" class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
            </label>

            <label class="block">
                <span class="mb-1 block text-xs font-semibold text-[#102B55]">Judul</span>
                <input v-model="form.title" type="text" class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
            </label>

            <label class="block">
                <span class="mb-1 block text-xs font-semibold text-[#102B55]">Deskripsi</span>
                <textarea v-model="form.description" rows="3" class="w-full border border-[#DCE3EC] px-3 py-2 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]" />
            </label>

            <div class="grid gap-3 sm:grid-cols-2">
                <label class="block">
                    <span class="mb-1 block text-xs font-semibold text-[#102B55]">Label tombol</span>
                    <input v-model="form.more_label" type="text" class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
                </label>
                <label class="block">
                    <span class="mb-1 block text-xs font-semibold text-[#102B55]">Tautan tombol</span>
                    <input v-model="form.more_href" type="text" class="min-h-10 w-full border border-[#DCE3EC] px-3 text-sm focus:border-[#0759A5] focus:outline-none focus:ring-1 focus:ring-[#0759A5]">
                </label>
            </div>

            <label class="flex items-center gap-2 text-xs text-[#53647A]">
                <input v-model="form.is_active" type="checkbox" class="rounded border-[#CBD7E4] text-[#0759A5] focus:ring-[#0759A5]">
                Tampilkan bagian ini
            </label>

            <button type="submit" class="min-h-11 w-full bg-[#0759A5] px-4 text-sm font-semibold text-white hover:bg-[#102B55] disabled:opacity-60" :disabled="form.processing">
                {{ form.processing ? 'Menyimpan…' : 'Simpan pengaturan' }}
            </button>
        </form>

        <p v-else class="m-0 border border-dashed border-[#CBD7E4] bg-[#FAFBFD] px-4 py-8 text-center text-sm text-[#718096]">
            Bagian magang belum tersedia pada CMS halaman utama. Jalankan seeder konten halaman utama.
        </p>
    </InternshipShell>
</template>
