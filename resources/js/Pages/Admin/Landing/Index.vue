<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import AdminIcon from '@/Components/Admin/AdminIcon.vue';

defineProps({
    summary: { type: Object, required: true },
});

const modules = [
    { key: 'hero', label: 'Hero Beranda', description: 'Judul utama, deskripsi, gambar, dan tombol aksi.', href: '/admin/landing/hero', icon: 'newspaper' },
    { key: 'news', label: 'Berita', description: 'Berita unggulan dan daftar berita terbaru.', href: '/admin/landing/news', icon: 'newspaper' },
    { key: 'programs', label: 'Program Siaran', description: 'Program unggulan yang tampil di beranda.', href: '/admin/landing/programs', icon: 'tv' },
    { key: 'schedule', label: 'Jadwal Siaran', description: 'Hari dan daftar acara jadwal siaran.', href: '/admin/landing/schedule', icon: 'calendar' },
    { key: 'gallery', label: 'Galeri', description: 'Foto dokumentasi kegiatan.', href: '/admin/landing/gallery', icon: 'image' },
    { key: 'live', label: 'Live Streaming', description: 'Panel siaran langsung dan tautan stream.', href: '/admin/landing/live', icon: 'radio' },
    { key: 'profile', label: 'Halaman Profil', description: 'Profil institusi dan fakta singkat.', href: '/admin/landing/profile', icon: 'user' },
    { key: 'settings', label: 'Identitas & Navigasi', description: 'Logo, label, menu, media sosial, dan footer.', href: '/admin/landing/settings', icon: 'settings' },
];
</script>

<template>
    <Head title="CMS Halaman Utama" />

    <AuthenticatedLayout>
        <div class="mx-auto max-w-[1328px] px-4 py-6 sm:px-6 lg:py-8">
            <div class="mb-5 border-b border-[#DCE3EC] pb-4">
                <p class="mb-1 text-[11px] font-semibold uppercase tracking-[0.16em] text-[#0759A5]">Konten Website</p>
                <h2 class="m-0 text-xl font-bold tracking-tight text-[#102B55] md:text-2xl">Halaman Utama</h2>
                <p class="mb-0 mt-1 max-w-[640px] text-sm leading-relaxed text-[#53647A]">
                    Kelola seluruh konten yang tampil pada halaman beranda publik TVRI Kalimantan Barat.
                </p>
            </div>

            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                <Link
                    v-for="module in modules"
                    :key="module.key"
                    :href="module.href"
                    class="group flex items-start gap-3 border border-[#DCE3EC] bg-white p-4 transition-colors hover:border-[#A9C8E8] hover:bg-[#FBFDFF] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1473C9]"
                >
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center bg-[#E8F1FB] text-[#0759A5]">
                        <AdminIcon :name="module.icon" size="h-5 w-5" />
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="flex items-baseline justify-between gap-2">
                            <span class="text-sm font-bold text-[#102B55]">{{ module.label }}</span>
                            <span class="shrink-0 text-[11px] font-semibold tabular-nums text-[#718096]">
                                {{ summary.counts[module.key] ?? '' }}
                            </span>
                        </span>
                        <span class="mt-0.5 block text-xs leading-5 text-[#53647A]">{{ module.description }}</span>
                    </span>
                    <AdminIcon name="chevronRight" size="h-4 w-4 shrink-0 text-[#B9C7D8]" />
                </Link>
            </div>

            <p class="m-0 mt-5 border border-dashed border-[#CBD7E4] bg-[#FAFBFD] px-4 py-3 text-xs leading-5 text-[#53647A]">
                Perubahan yang disimpan langsung tampil pada halaman beranda publik. Konten yang dinonaktifkan tidak akan ditampilkan.
            </p>
        </div>
    </AuthenticatedLayout>
</template>
