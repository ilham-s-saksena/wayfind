<?php

namespace Database\Seeders;

use App\Models\Landing\LandingGalleryItem;
use App\Models\Landing\LandingHeroAction;
use App\Models\Landing\LandingHeroSlide;
use App\Models\Landing\LandingLabel;
use App\Models\Landing\LandingNavigationItem;
use App\Models\Landing\LandingNewsItem;
use App\Models\Landing\LandingProfileFact;
use App\Models\Landing\LandingProgram;
use App\Models\Landing\LandingScheduleDay;
use App\Models\Landing\LandingScheduleItem;
use App\Models\Landing\LandingSection;
use App\Models\Landing\LandingSetting;
use App\Models\Landing\LandingSocialLink;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Migrates the former resources/js/data/landingPage.js content into the database.
 *
 * Every write uses updateOrCreate keyed on a stable natural key so this seeder can be
 * run repeatedly without duplicating rows or overwriting later administrator edits.
 */
class LandingPageSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedSettings();
        $this->seedLabels();
        $this->seedNavigation();
        $this->seedSocialLinks();
        $this->seedSections();
        $this->seedHero();
        $this->seedNews();
        $this->seedPrograms();
        $this->seedSchedule();
        $this->seedGallery();
        $this->seedProfileFacts();
    }

    protected function seedSettings(): void
    {
        LandingSetting::updateOrCreate(
            [],
            [
                'site_title' => 'TVRI Kalimantan Barat',
                'logo_path' => '/images/TVRI.svg',
                'fallback_image_path' => '/images/landing-placeholder.svg',
                'footer_statement' => 'Lembaga Penyiaran Publik · Untuk Kita Semua',
                'footer_service_description' => 'Jelajahi lingkungan TVRI Kalimantan Barat melalui peta pengunjung.',
                'footer_copyright_name' => 'TVRI Kalimantan Barat',
                'footer_information_label' => 'Informasi kontak resmi akan ditambahkan.',
                'footer_contact_href' => '#kontak',
                'footer_privacy_href' => '#kontak',
                'footer_sitemap_href' => '#beranda',
            ],
        );
    }

    protected function seedLabels(): void
    {
        $labels = [
            'utilityTitle' => ['Lembaga Penyiaran Publik', 'header'],
            'live' => ['TVRI Live', 'header'],
            'newsEmpty' => ['Belum ada berita yang dipublikasikan.', 'sections'],
            'newsPlaceholder' => ['Berita terbaru TVRI Kalimantan Barat akan ditampilkan di sini.', 'sections'],
            'galleryPlaceholder' => ['Foto kegiatan TVRI Kalimantan Barat', 'sections'],
            'serviceEyebrow' => ['Layanan publik', 'sections'],
            'footerNavigation' => ['Navigasi', 'footer'],
            'footerInformation' => ['Informasi', 'footer'],
            'footerService' => ['Layanan', 'footer'],
            'footerFollow' => ['Ikuti Kami', 'footer'],
            'footerMap' => ['Buka Peta TVRI', 'footer'],
            'mapLink' => ['Peta TVRI Kalbar', 'footer'],
            'privacy' => ['Kebijakan Privasi', 'footer'],
            'sitemap' => ['Peta Situs', 'footer'],
            'copyright' => ['Hak cipta dilindungi.', 'footer'],
            'demoNote' => ['Konten pada halaman ini merupakan contoh untuk pengembangan tampilan.', 'footer'],
        ];

        $order = 0;
        foreach ($labels as $key => [$label, $group]) {
            LandingLabel::updateOrCreate(
                ['key' => $key],
                ['label' => $label, 'group' => $group, 'sort_order' => $order++],
            );
        }
    }

    protected function seedNavigation(): void
    {
        $main = [
            ['beranda', 'Beranda', '#beranda'],
            ['berita', 'Berita', '#berita'],
            ['program', 'Program', '#program'],
            ['jadwal', 'Jadwal Siaran', '#jadwal'],
            ['magang', 'Program Magang', '/magang'],
        ];

        foreach ($main as $index => [$key, $label, $url]) {
            LandingNavigationItem::updateOrCreate(
                ['key' => $key],
                ['label' => $label, 'url' => $url, 'group' => 'main', 'sort_order' => $index, 'is_active' => true],
            );
        }

        $utility = [
            ['tentang', 'Tentang TVRI', '#profil'],
            ['magang-utility', 'Program Magang', '/magang'],
            ['kontak', 'Kontak', '#kontak'],
        ];

        foreach ($utility as $index => [$key, $label, $url]) {
            LandingNavigationItem::updateOrCreate(
                ['key' => $key],
                ['label' => $label, 'url' => $url, 'group' => 'utility', 'sort_order' => $index, 'is_active' => true],
            );
        }
    }

    protected function seedSocialLinks(): void
    {
        $links = [
            ['youtube', 'YouTube', 'https://www.youtube.com/@TVRIKalbar'],
            ['instagram', 'Instagram', 'https://www.instagram.com/tvri_kalbar'],
            ['tiktok', 'TikTok', 'https://www.tiktok.com/@tvri.kalbar'],
            ['x', 'X', 'https://x.com/tvri_kalbar'],
        ];

        foreach ($links as $index => [$platform, $label, $url]) {
            LandingSocialLink::updateOrCreate(
                ['platform' => $platform],
                ['label' => $label, 'url' => $url, 'sort_order' => $index, 'is_active' => true],
            );
        }
    }

    protected function seedSections(): void
    {
        $sections = [
            [
                'key' => 'news',
                'title' => 'Berita Terbaru',
                'more_label' => 'Lihat Semua Berita',
                'more_href' => '#berita',
            ],
            [
                'key' => 'live',
                'title' => 'Siaran Langsung',
                'description' => 'Saksikan siaran TVRI Kalimantan Barat secara langsung di sini.',
                'meta' => [
                    'status' => 'Segera hadir',
                    'stream_url' => 'https://tvri.go.id/saluran/tvri-kalimantan-barat',
                    'action_label' => 'Tonton Sekarang',
                    'availability_note' => 'Layanan streaming belum tersedia. Panel ini akan aktif setelah integrasi siaran disiapkan.',
                    'image_path' => '/images/live-streaming.png',
                    'image_alt' => 'Ilustrasi suasana studio siaran TVRI Kalimantan Barat',
                ],
            ],
            [
                'key' => 'programs',
                'title' => 'Program Unggulan',
                'more_label' => 'Lihat Semua Program',
                'more_href' => '#program',
                'empty_title' => 'Program TVRI Kalimantan Barat',
                'empty_message' => 'Informasi program dan tayangan akan diperbarui di halaman ini.',
            ],
            [
                'key' => 'schedule',
                'title' => 'Jadwal Siaran',
                'more_label' => 'Lihat Jadwal Lengkap',
                'more_href' => '#jadwal',
                'empty_message' => 'Jadwal siaran belum tersedia. Silakan kunjungi kembali untuk informasi terbaru.',
                'meta' => [
                    'timezone' => 'Waktu setempat · WIB',
                    'note' => 'Jadwal contoh untuk pengembangan tampilan.',
                ],
            ],
            [
                'key' => 'profile',
                'title' => 'Tentang TVRI Kalimantan Barat',
                'description' => 'TVRI Kalimantan Barat merupakan bagian dari Lembaga Penyiaran Publik Televisi Republik Indonesia yang hadir melayani masyarakat melalui informasi, pendidikan, dan hiburan yang berakar pada budaya Kalimantan Barat.',
                'more_label' => 'Kenali Lebih Lanjut',
                'more_href' => '#profil',
                'meta' => [
                    'image_path' => '/images/Gedung.jpeg',
                    'image_alt' => 'Gedung TVRI Kalimantan Barat di Pontianak',
                ],
            ],
            [
                'key' => 'gallery',
                'title' => 'Galeri',
                'more_label' => 'Lihat Galeri',
                'more_href' => '#galeri',
            ],
            [
                'key' => 'internship',
                'eyebrow' => 'Layanan publik',
                'title' => 'Program Magang',
                'description' => 'Lihat ketersediaan divisi, kapasitas, dan jadwal lowongan magang TVRI Kalimantan Barat.',
                'more_label' => 'Buka Portal Magang',
                'more_href' => '/magang',
            ],
        ];

        foreach ($sections as $section) {
            LandingSection::updateOrCreate(
                ['key' => $section['key']],
                [...$section, 'is_active' => true],
            );
        }
    }

    protected function seedHero(): void
    {
        $slide = LandingHeroSlide::updateOrCreate(
            ['key' => 'utama'],
            [
                'eyebrow' => 'TVRI Kalimantan Barat',
                'title' => 'Menyajikan informasi untuk Kalimantan Barat',
                'description' => 'Bersama TVRI, kita membangun negeri dari Bumi Khatulistiwa.',
                'image_path' => '/images/Gedung.jpeg',
                'image_alt' => 'Gedung TVRI Kalimantan Barat di Pontianak',
                'is_active' => true,
            ],
        );

        $actions = [
            ['Jelajahi Peta TVRI Kalbar', '/map', 'primary', 'map'],
            ['Program Magang', '/magang', 'secondary', 'education'],
        ];

        foreach ($actions as $index => [$label, $url, $variant, $icon]) {
            LandingHeroAction::updateOrCreate(
                ['landing_hero_slide_id' => $slide->id, 'label' => $label],
                ['url' => $url, 'variant' => $variant, 'icon' => $icon, 'sort_order' => $index],
            );
        }
    }

    protected function seedNews(): void
    {
        // Reverse chronological order matches the original display order (newest first).
        $items = [
            [
                'key' => 'perkuat-strategi-digital-tvri-kalbar',
                'title' => 'Perkuat Strategi Digital, TVRI Kalbar Gelar In House Training Konten Media Baru',
                'category' => 'Kegiatan',
                'excerpt' => 'Lembaga Penyiaran Publik (LPP) TVRI Stasiun Kalimantan Barat terus berupaya meningkatkan kualitas penyebarluasan informasi melalui platform digital.',
                'image_path' => '/images/berita1.png',
                'fallback_image_path' => '/images/ilustrasi-kapuas.svg',
                'image_alt' => 'Ilustrasi Jembatan Kapuas di Pontianak',
                'published_at' => '2026-11-17',
                'url' => '#berita',
                'is_lead' => true,
                'sort_order' => 0,
            ],
            [
                'key' => 'launching-club-olahraga-domino',
                'title' => 'TVRI Kalbar Launching Club Olahraga Domino dirangakai dengan Nobar Pildun U-17 2026',
                'category' => 'Kegiatan',
                'image_path' => '/images/berita2.png',
                'fallback_image_path' => '/images/ilustrasi-pendidikan.svg',
                'image_alt' => 'Ilustrasi kegiatan pendidikan di Kalimantan Barat',
                'published_at' => '2026-11-20',
                'url' => '#berita',
                'is_lead' => false,
                'sort_order' => 1,
            ],
            [
                'key' => 'kunjungan-sekolah-islam-muhammad-al-fatih',
                'title' => '62 Murid Sekolah Islam Muhammad Al Fatih Pontianak Kunjungi TVRI Kalbar, Kenali Dunia Penyiaran',
                'category' => 'Kegiatan',
                'image_path' => '/images/berita3.png',
                'fallback_image_path' => '/images/ilustrasi-budaya.svg',
                'image_alt' => 'Ilustrasi motif budaya Dayak',
                'published_at' => '2026-11-23',
                'url' => '#berita',
                'is_lead' => false,
                'sort_order' => 2,
            ],
            [
                'key' => 'simposium-pertambangan-rakyat',
                'title' => 'Kepala TVRI Kalbar Hadiri Simposium Pertambangan Rakyat, Bahas Transformasi Menuju Industri Hijau',
                'category' => 'Kegiatan',
                'image_path' => '/images/berita4.png',
                'fallback_image_path' => '/images/ilustrasi-olahraga.svg',
                'image_alt' => 'Ilustrasi arena olahraga daerah',
                'published_at' => '2026-11-25',
                'url' => '#berita',
                'is_lead' => false,
                'sort_order' => 3,
            ],
        ];

        foreach ($items as $item) {
            LandingNewsItem::updateOrCreate(
                ['key' => $item['key']],
                [...$item, 'published_at' => Carbon::parse($item['published_at']), 'is_active' => true],
            );
        }
    }

    protected function seedPrograms(): void
    {
        $programs = [
            [
                'key' => 'kalbar-hari-ini',
                'title' => 'Kalimantan Barat Hari Ini',
                'category' => 'Berita',
                'description' => 'Rangkuman peristiwa dan isu daerah dari Pontianak dan kabupaten sekitar.',
                'image_path' => '/images/kbhi.png',
                'fallback_image_path' => '/images/ilustrasi-studio.svg',
                'image_alt' => 'Ilustrasi program berita Kalbar Hari Ini',
            ],
            [
                'key' => 'ini-borneo',
                'title' => 'Ini Borneo',
                'category' => 'Dokumenter',
                'description' => 'Program Gabungan dokumenter dan liputan khusus yang menampilkan keindahan alam, budaya, dan kehidupan masyarakat Kalimantan.',
                'image_path' => '/images/ib.png',
                'fallback_image_path' => '/images/ilustrasi-kapuas.svg',
                'image_alt' => 'Ilustrasi program dokumenter Jejak Khatulistiwa',
            ],
            [
                'key' => 'dialog-publik',
                'title' => 'Dialog Publik',
                'category' => 'Budaya',
                'description' => 'Program diskusi dan wawancara dengan narasumber dari berbagai bidang, membahas isu-isu terkini di Kalimantan Barat.',
                'image_path' => '/images/dialog-publik.png',
                'fallback_image_path' => '/images/ilustrasi-budaya.svg',
                'image_alt' => 'Ilustrasi program Budaya Kita',
            ],
        ];

        foreach ($programs as $index => $program) {
            LandingProgram::updateOrCreate(
                ['key' => $program['key']],
                [...$program, 'sort_order' => $index, 'is_active' => true],
            );
        }
    }

    protected function seedSchedule(): void
    {
        $days = [
            ['hari-ini', 'Hari Ini', ['06:00' => 'Berita Pagi', '07:00' => 'Seputar Kalbar', '09:00' => 'Kalbar Hari Ini', '12:00' => 'Siang Bersama TVRI', '15:00' => 'Jejak Khatulistiwa']],
            ['besok', 'Besok', ['06:00' => 'Berita Pagi', '08:00' => 'Ragam Kalbar', '10:00' => 'Dialog Daerah', '13:00' => 'Budaya Kita', '16:00' => 'Seputar Kalbar']],
            ['lusa', 'Lusa', ['06:00' => 'Berita Pagi', '07:30' => 'Kabar Pendidikan', '09:30' => 'Kalbar Hari Ini', '12:00' => 'Siang Bersama TVRI', '15:30' => 'Jejak Khatulistiwa']],
        ];

        foreach ($days as $dayIndex => [$key, $label, $items]) {
            $day = LandingScheduleDay::updateOrCreate(
                ['key' => $key],
                ['label' => $label, 'sort_order' => $dayIndex, 'is_active' => true],
            );

            foreach (array_values($items) as $itemIndex => $title) {
                $time = array_keys($items)[$itemIndex];

                LandingScheduleItem::updateOrCreate(
                    ['landing_schedule_day_id' => $day->id, 'time' => $time, 'title' => $title],
                    ['sort_order' => $itemIndex],
                );
            }
        }
    }

    protected function seedGallery(): void
    {
        $items = [
            ['galeri-1', '/images/berita1.png', '/images/ilustrasi-studio.svg', 'Ilustrasi kegiatan produksi di studio', 'Produksi program studio'],
            ['galeri-2', '/images/berita2.png', '/images/ilustrasi-kapuas.svg', 'Ilustrasi Jembatan Kapuas', 'Jembatan Kapuas, Pontianak'],
            ['galeri-3', '/images/berita3.png', '/images/ilustrasi-budaya.svg', 'Ilustrasi motif budaya Dayak', 'Kegiatan budaya daerah'],
            ['galeri-4', '/images/Gedung.jpeg', '/images/Gedung.jpeg', 'Gedung TVRI Kalimantan Barat', 'Gedung TVRI Kalimantan Barat'],
            ['galeri-5', '/images/dialog-publik.png', '/images/ilustrasi-olahraga.svg', 'Ilustrasi kegiatan olahraga daerah', 'Liputan olahraga daerah'],
        ];

        foreach ($items as $index => [$key, $image, $fallback, $alt, $caption]) {
            LandingGalleryItem::updateOrCreate(
                ['key' => $key],
                [
                    'image_path' => $image,
                    'fallback_image_path' => $fallback,
                    'alt' => $alt,
                    'sort_order' => $index,
                    'is_active' => true,
                ],
            );
        }
    }

    protected function seedProfileFacts(): void
    {
        $facts = [
            ['status', 'Status', 'Lembaga Penyiaran Publik'],
            ['wilayah', 'Wilayah layanan', 'Kalimantan Barat'],
            ['kantor', 'Kantor pusat', 'Pontianak'],
        ];

        foreach ($facts as $index => [$key, $label, $value]) {
            LandingProfileFact::updateOrCreate(
                ['key' => $key],
                ['label' => $label, 'value' => $value, 'sort_order' => $index],
            );
        }
    }
}
