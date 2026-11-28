<script setup>
import { computed, ref } from 'vue';
import { usePage } from '@inertiajs/vue3';
import AdminSidebar from '@/Components/Admin/AdminSidebar.vue';
import AdminTopbar from '@/Components/Admin/AdminTopbar.vue';

const sidebarOpen = ref(false);
const page = usePage();

const currentPath = computed(() => {
    const url = page.url || '/';

    return url.split('?')[0].replace(/\/+$/, '') || '/';
});

const exactTitles = {
    '/dashboard': { title: 'Dashboard', breadcrumb: ['Admin', 'Dashboard'] },
    '/profile': { title: 'Profil Akun', breadcrumb: ['Admin', 'Profil Akun'] },
    '/admin/landing': { title: 'Halaman Utama', breadcrumb: ['Admin', 'Konten Website', 'Halaman Utama'] },
    '/admin/landing/hero': { title: 'Hero Beranda', breadcrumb: ['Admin', 'Konten Website', 'Hero Beranda'] },
    '/admin/landing/news': { title: 'Berita', breadcrumb: ['Admin', 'Konten Website', 'Berita'] },
    '/admin/landing/programs': { title: 'Program Siaran', breadcrumb: ['Admin', 'Konten Website', 'Program Siaran'] },
    '/admin/landing/schedule': { title: 'Jadwal Siaran', breadcrumb: ['Admin', 'Konten Website', 'Jadwal Siaran'] },
    '/admin/landing/gallery': { title: 'Galeri', breadcrumb: ['Admin', 'Konten Website', 'Galeri'] },
    '/admin/landing/live': { title: 'Live Streaming', breadcrumb: ['Admin', 'Konten Website', 'Live Streaming'] },
    '/admin/landing/profile': { title: 'Halaman Profil', breadcrumb: ['Admin', 'Konten Website', 'Halaman Profil'] },
    '/admin/landing/settings': { title: 'Identitas & Navigasi', breadcrumb: ['Admin', 'Konten Website', 'Identitas & Navigasi'] },
    '/admin/internship': { title: 'Manajemen Magang', breadcrumb: ['Admin', 'Program Magang', 'Manajemen Magang'] },
    '/admin/internship/applications': { title: 'Pengajuan Magang', breadcrumb: ['Admin', 'Program Magang', 'Pengajuan Magang'] },
    '/admin/internship/divisions': { title: 'Data Divisi', breadcrumb: ['Admin', 'Program Magang', 'Data Divisi'] },
    '/admin/internship/participants': { title: 'Peserta Magang', breadcrumb: ['Admin', 'Program Magang', 'Peserta Magang'] },
    '/admin/internship/settings': { title: 'Pengaturan Halaman', breadcrumb: ['Admin', 'Program Magang', 'Pengaturan Halaman'] },
    '/admin/buildings': { title: 'Management Maps', breadcrumb: ['Admin', 'Peta & Navigasi', 'Gedung'] },
    '/admin/buildings/create': { title: 'Tambah Gedung', breadcrumb: ['Admin', 'Management Maps', 'Tambah Gedung'] },
};

const patternTitles = [
    { pattern: /^\/admin\/internship\/applications\/[^/]+$/, title: 'Detail Pengajuan' },
    { pattern: /^\/admin\/buildings\/[^/]+\/floors\/create$/, title: 'Tambah Lantai' },
    { pattern: /^\/admin\/buildings\/[^/]+\/floors\/[^/]+\/editor$/, title: 'Editor Peta' },
    { pattern: /^\/admin\/buildings\/[^/]+\/floors\/[^/]+\/edit$/, title: 'Ubah Lantai' },
    { pattern: /^\/admin\/buildings\/[^/]+\/floors$/, title: 'Lantai Gedung' },
    { pattern: /^\/admin\/buildings\/[^/]+\/edit$/, title: 'Ubah Gedung' },
    { pattern: /^\/admin\/buildings\/[^/]+$/, title: 'Detail Gedung' },
    { pattern: /^\/admin\/floors\/[^/]+\/places\/create$/, title: 'Tambah Destinasi' },
    { pattern: /^\/admin\/floors\/[^/]+\/places\/[^/]+\/edit$/, title: 'Ubah Destinasi' },
    { pattern: /^\/admin\/floors\/[^/]+\/places$/, title: 'Destinasi' },
];

const currentPage = computed(() => {
    const path = currentPath.value;
    const exact = exactTitles[path];

    if (exact) {
        return exact;
    }

    const matched = patternTitles.find((entry) => entry.pattern.test(path));

    if (! matched) {
        return { title: 'Panel Admin', breadcrumb: ['Admin'] };
    }

    const group = matched.pattern.source.includes('internship')
        ? 'Program Magang'
        : 'Management Maps';

    return { title: matched.title, breadcrumb: ['Admin', group, matched.title] };
});
</script>

<template>
    <div class="min-h-screen bg-[#F7F9FC] font-sans text-[#14243B] antialiased">
        <AdminSidebar :open="sidebarOpen" @close="sidebarOpen = false" />

        <div class="flex min-h-screen flex-col lg:pl-[272px]">
            <AdminTopbar :title="currentPage.title" :breadcrumb="currentPage.breadcrumb" @open-menu="sidebarOpen = true" />

            <header v-if="$slots.header" class="border-b border-[#DCE3EC] bg-white">
                <div class="mx-auto max-w-[1328px] px-4 py-4 sm:px-6">
                    <slot name="header" />
                </div>
            </header>

            <main class="flex-1">
                <slot />
            </main>

            <footer class="border-t border-[#DCE3EC] px-4 py-4 sm:px-6">
                <div class="mx-auto flex max-w-[1328px] flex-wrap items-center justify-between gap-2 text-[11px] text-[#718096]">
                    <span>© {{ new Date().getFullYear() }} TVRI Kalimantan Barat · Panel Admin</span>
                    <span>Data pada panel ini merupakan contoh untuk pengembangan tampilan.</span>
                </div>
            </footer>
        </div>
    </div>
</template>
