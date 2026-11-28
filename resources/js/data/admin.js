/**
 * Centralized interim admin content. Replace with Laravel/Inertia props when the CMS modules exist.
 * All figures are prototype data for interface development only.
 */
export const adminBrand = {
    name: 'TVRI Kalimantan Barat',
    panelLabel: 'ADMIN PANEL',
    logo: '/images/TVRI.svg',
    homeHref: '/',
};

export const adminNavigation = [
    {
        label: 'Ringkasan',
        items: [
            { label: 'Dashboard', icon: 'dashboard', href: '/dashboard' },
        ],
    },
    {
        label: 'Peta & Navigasi',
        items: [
            { label: 'Management Maps', icon: 'map', href: '/admin/buildings', also: ['/admin/floors'] },
        ],
    },
    {
        label: 'Konten Website',
        items: [
            { label: 'Halaman Utama', icon: 'dashboard', href: '/admin/landing', also: ['/admin/landing'] },
        ],
    },
    {
        label: 'Program Magang',
        items: [
            { label: 'Manajemen Magang', icon: 'briefcase', href: '/admin/internship', also: ['/admin/internship'] },
            { label: 'Pengajuan Magang', icon: 'file', href: '/admin/internship/applications' },
            { label: 'Data Divisi', icon: 'dashboard', href: '/admin/internship/divisions' },
            { label: 'Peserta Magang', icon: 'users', href: '/admin/internship/participants' },
            { label: 'Pengaturan Halaman', icon: 'settings', href: '/admin/internship/settings' },
        ],
    },
    {
        label: 'System',
        items: [
            { label: 'Pengaturan', icon: 'settings', module: 'settings' },
        ],
    },
];

export const adminLabels = {
    comingSoon: 'Segera hadir',
    comingSoonTitle: 'Modul belum tersedia',
    comingSoonLegend: 'Penanda titik menunjukkan modul yang belum tersedia.',
    viewPublicSite: 'Lihat situs publik',
    openMenu: 'Buka menu',
    closeMenu: 'Tutup menu',
    search: 'Cari konten',
    notifications: 'Notifikasi',
    notificationsEmpty: 'Belum ada notifikasi baru.',
    account: 'Akun',
    logout: 'Keluar',
    profile: 'Profil akun',
    prototypeNote: 'Data pada panel ini diambil langsung dari basis data situs.',
};

export const adminUser = {
    name: 'Admin TVRI Kalbar',
    role: 'Administrator',
    initials: 'AT',
};

export const loginContent = {
    title: 'Masuk ke Panel Admin',
    brandName: 'TVRI Kalimantan Barat',
    brandTagline: 'Lembaga Penyiaran Publik',
    eyebrow: 'Panel administrator',
    heading: 'Selamat Datang',
    description: 'Masuk untuk mengelola konten dan informasi TVRI Kalimantan Barat.',
    submitLabel: 'Masuk',
    processingLabel: 'Memproses…',
    emailLabel: 'Email',
    emailPlaceholder: 'nama@tvrikalbar.id',
    passwordLabel: 'Kata Sandi',
    passwordPlaceholder: 'Masukkan kata sandi',
    rememberLabel: 'Ingat saya di perangkat ini',
    forgotLabel: 'Lupa kata sandi?',
    showPassword: 'Tampilkan kata sandi',
    hidePassword: 'Sembunyikan kata sandi',
    backToSite: 'Kembali ke situs utama',
    supportNote: 'Akses panel hanya untuk administrator yang berwenang.',
    highlights: [
        { title: 'Kelola konten redaksi', description: 'Berita, program, jadwal siaran, dan galeri dalam satu panel.' },
        { title: 'Pantau program magang', description: 'Ketersediaan divisi dan penempatan peserta dapat diperiksa kapan saja.' },
        { title: 'Kelola peta pengunjung', description: 'Perbarui gedung, lantai, dan destinasi peta TVRI Kalbar.' },
    ],
    visual: {
        image: '/images/Gedung.jpeg',
        imageAlt: 'Gedung TVRI Kalimantan Barat di Pontianak',
        caption: 'Kantor TVRI Kalimantan Barat, Pontianak',
    },
    footerNote: '© ' + new Date().getFullYear() + ' TVRI Kalimantan Barat',
};
