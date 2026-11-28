<?php

namespace App\Support;

use App\Models\Internship\InternshipDivision;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * Builds the Internship portal payload. Header, footer, navigation and labels
 * are reused from the Landing Page CMS so both pages stay in sync.
 */
class InternshipContent
{
    public function __construct(
        protected LandingContent $landing,
        protected InternshipAvailability $availability,
    ) {}

    public function portal(): array
    {
        $base = $this->landing->build();
        $divisions = $this->activeDivisions();
        $summaries = $divisions->map(fn (InternshipDivision $division) => $this->availability->summarize($division));
        $totals = $this->availability->totals($summaries);

        $reference = now()->locale('id')->translatedFormat('j F Y');
        $labels = $base['labels'];

        return [
            'title' => 'Program Magang '.($base['title'] ?? 'TVRI Kalimantan Barat'),
            'brand' => $base['logo'],
            'socialLinks' => $base['socialLinks'],
            'activeHref' => '/magang',
            'navigation' => $this->internshipNavigation($base['navigation']),
            'utilityLinks' => $base['utilityLinks'],
            'headerLabels' => [
                'utilityTitle' => $labels['utilityTitle'] ?? 'Lembaga Penyiaran Publik',
                'live' => $labels['live'] ?? 'TVRI Live',
            ],
            'hero' => [
                'eyebrow' => 'Portal layanan magang',
                'title' => 'Program Magang TVRI Kalimantan Barat',
                'description' => 'Temukan kesempatan belajar, mengembangkan keterampilan, dan mendapatkan pengalaman langsung di lingkungan penyiaran publik TVRI Kalimantan Barat.',
                'image' => '/images/Gedung.jpeg',
                'imageAlt' => 'Gedung TVRI Kalimantan Barat',
                'primaryAction' => ['label' => 'Jelajahi Divisi', 'href' => '#divisi'],
                'facts' => [
                    ['label' => 'Periode magang', 'value' => '1–3 bulan, sesuai divisi'],
                    ['label' => 'Data diperbarui', 'value' => $reference],
                    ['label' => 'Penyelenggara', 'value' => 'TVRI Kalimantan Barat'],
                ],
            ],
            'overviewHeading' => [
                'eyebrow' => 'Ringkasan ketersediaan',
                'title' => 'Kapasitas magang saat ini',
            ],
            'stats' => [
                'divisions' => 'Total Divisi',
                'divisionsNote' => 'Divisi yang tampil pada portal',
                'capacity' => 'Total Kapasitas',
                'capacityNote' => 'Slot peserta di seluruh divisi',
                'occupied' => 'Slot Terisi',
                'occupiedNote' => 'Peserta magang aktif saat ini',
                'available' => 'Slot Tersedia',
                'availableNote' => 'Dapat diajukan saat ini',
            ],
            'statsNote' => "Angka dihitung dari data penempatan magang aktif per {$reference}. Slot pada divisi yang ditutup sementara tidak dihitung sebagai slot tersedia.",
            'totals' => $totals,
            'divisions' => [
                'eyebrow' => 'Divisi dan kapasitas',
                'title' => 'Ketersediaan divisi magang',
                'description' => 'Pilih divisi yang paling sesuai dengan minat Anda. Setiap kartu menampilkan kapasitas, status, dan perkiraan jadwal lowongan berikutnya.',
                'empty' => [
                    'title' => 'Belum ada divisi yang dipublikasikan',
                    'description' => 'Informasi divisi magang akan ditampilkan di halaman ini setelah data tersedia.',
                ],
                'items' => $summaries->all(),
            ],
            'divisionCard' => $this->cardLabels(),
            'queueNote' => [
                'title' => 'Cara membaca ketersediaan',
                'description' => 'Status dihitung dari jumlah peserta magang aktif dan tanggal selesainya. Tanggal pada linimasa adalah perkiraan kapan slot dapat terbuka, bukan jaminan atau reservasi. Pendaftaran dan verifikasi tetap mengikuti kebijakan koordinator magang TVRI Kalimantan Barat.',
                'action' => 'Informasi kontak',
                'href' => '/#kontak',
            ],
            'detail' => $this->detailLabels(),
            'application' => [
                'steps' => [
                    'Pilih divisi yang sesuai dan periksa kapasitas yang tersedia.',
                    'Lengkapi formulir pendaftaran daring beserta dokumen pendukung.',
                    'Pantau nomor pendaftaran Anda untuk proses verifikasi administrasi.',
                    'Ikuti verifikasi dan penjadwalan wawancara sebelum penetapan periode magang.',
                ],
                'note' => 'Informasi ini bersifat umum. Ketentuan akhir, jadwal, dan hasil seleksi mengikuti keputusan koordinator magang TVRI Kalimantan Barat.',
            ],
            'footerLabels' => [
                'footerNavigation' => $labels['footerNavigation'] ?? 'Navigasi',
                'footerInformation' => $labels['footerInformation'] ?? 'Informasi',
                'footerService' => $labels['footerService'] ?? 'Layanan',
                'footerFollow' => $labels['footerFollow'] ?? 'Ikuti Kami',
                'demoNote' => $labels['demoNote'] ?? '',
                'footerMap' => $labels['footerMap'] ?? 'Buka Peta TVRI',
                'mapLink' => $labels['mapLink'] ?? 'Peta TVRI Kalbar',
                'privacy' => $labels['privacy'] ?? 'Kebijakan Privasi',
                'sitemap' => $labels['sitemap'] ?? 'Peta Situs',
                'copyright' => $labels['copyright'] ?? 'Hak cipta dilindungi.',
            ],
            'footer' => $base['footer'],
        ];
    }

    public function division(string $slug): ?array
    {
        $division = InternshipDivision::query()
            ->active()
            ->where('slug', $slug)
            ->with(['activities', 'requirements', 'documentRequirements'])
            ->first();

        if (! $division) {
            return null;
        }

        $summary = $this->availability->summarize($division);
        $summary['activePlacements'] = $this->activePlacements($division);

        return $summary;
    }

    public function applicationContext(string $slug): ?array
    {
        $division = InternshipDivision::query()
            ->where('slug', $slug)
            ->with(['documentRequirements'])
            ->first();

        if (! $division || ! $this->availability->isAccepting($division)) {
            return null;
        }

        $summary = $this->availability->summarize($division);

        return [
            'division' => [
                'id' => $division->id,
                'slug' => $division->slug,
                'name' => $division->name,
                'category' => $division->category,
                'summary' => $division->summary,
                'description' => $division->description,
                'duration' => $division->duration,
                'capacity' => $summary['capacity'],
                'occupied' => $summary['occupied'],
                'available' => $summary['available'],
                'statusLabel' => $summary['statusLabel'],
                'statusDescription' => $summary['statusDescription'],
                'availability' => $summary['availability'],
                'nextAvailability' => $summary['nextAvailability'],
                'requirements' => $division->requirements->pluck('description')->all(),
            ],
            'documents' => $division->documentRequirements->map(fn ($document): array => [
                'key' => $document->key,
                'label' => $document->label,
                'description' => $document->description,
                'required' => $document->is_required,
            ])->all(),
        ];
    }

    protected function activeDivisions(): Collection
    {
        return InternshipDivision::query()
            ->active()
            ->ordered()
            ->with(['activities', 'requirements'])
            ->get();
    }

    protected function activePlacements(InternshipDivision $division): array
    {
        return $division->participants()
            ->present(CarbonImmutable::today()->toDateString())
            ->orderBy('end_date')
            ->get()
            ->map(fn ($participant): array => [
                'id' => $participant->id,
                'display_name' => $participant->display_name,
                'institution' => $participant->institution,
                'startLabel' => $participant->start_date?->locale('id')->translatedFormat('j F Y'),
                'endLabel' => $participant->end_date?->locale('id')->translatedFormat('j F Y'),
            ])->all();
    }

    /**
     * Mark the internship entry active within the shared landing navigation.
     */
    protected function internshipNavigation(array $items): array
    {
        return array_map(function (array $item): array {
            return $item['href'] === '/magang'
                ? [...$item, 'active' => true]
                : $item;
        }, $items);
    }

    protected function cardLabels(): array
    {
        return [
            'capacity' => 'Kapasitas',
            'occupied' => 'Terisi',
            'available' => 'Tersedia',
            'capacityHeading' => 'Tingkat kapasitas',
            'occupancyLabel' => 'slot terisi',
            'upcoming' => 'Ketersediaan mendatang',
            'nextAvailability' => 'Perkiraan slot berikutnya',
            'scheduleToggle' => 'Lihat jadwal ketersediaan',
            'scheduleToggleHide' => 'Sembunyikan jadwal ketersediaan',
            'detail' => 'Lihat Detail',
            'apply' => 'Ajukan Magang',
            'applyClosed' => 'Pendaftaran ditutup',
            'availableNow' => 'Tersedia sekarang',
            'additionalExpected' => 'perkiraan penambahan',
            'slot' => 'slot',
            'notScheduled' => 'Belum dijadwalkan',
            'today' => 'Saat ini',
            'slotAvailable' => 'slot tersedia',
            'slotExpected' => 'slot diperkirakan tersedia',
            'noUpcoming' => 'Tidak ada jadwal lowongan mendatang dari peserta aktif saat ini.',
            'disclaimer' => 'Perkiraan slot berikutnya, bukan reservasi. Ketersediaan dapat berubah sesuai kebijakan koordinator magang.',
        ];
    }

    protected function detailLabels(): array
    {
        return [
            'overviewTitle' => 'Ringkasan divisi',
            'activitiesTitle' => 'Aktivitas dan pengalaman belajar',
            'requirementsTitle' => 'Persyaratan magang',
            'internsTitle' => 'Peserta magang aktif',
            'internsEmpty' => 'Belum ada peserta magang aktif pada divisi ini.',
            'internTable' => ['name' => 'Nama', 'institution' => 'Institusi', 'period' => 'Periode'],
            'privacyNote' => 'Nama peserta ditampilkan dalam bentuk singkat untuk menjaga privasi. Tanggal selesai digunakan untuk menghitung perkiraan ketersediaan slot.',
            'capacityTitle' => 'Ketersediaan saat ini',
            'capacityLabels' => ['capacity' => 'Kapasitas', 'occupied' => 'Terisi', 'available' => 'Tersedia'],
            'nextAvailabilityLabel' => 'Perkiraan slot berikutnya',
            'availableNow' => 'Tersedia sekarang',
            'notScheduled' => 'Belum dijadwalkan',
            'timelineTitle' => 'Perkiraan ketersediaan mendatang',
            'timelineToday' => 'Saat ini',
            'timelineNote' => 'Tanggal dihitung dari jadwal selesai peserta magang aktif. Ketersediaan bersifat perkiraan, bukan reservasi slot.',
            'timelineLabels' => [
                'today' => 'Saat ini',
                'available' => 'Tersedia',
                'occupied' => 'Terisi',
                'additionalExpected' => 'perkiraan penambahan',
                'slotAvailable' => 'slot tersedia',
                'slotExpected' => 'slot diperkirakan tersedia',
                'noUpcoming' => 'Tidak ada jadwal lowongan mendatang dari peserta aktif saat ini.',
                'disclaimer' => 'Tanggal dihitung dari jadwal selesai peserta magang aktif. Ketersediaan bersifat perkiraan, bukan reservasi slot.',
            ],
            'applicationTitle' => 'Informasi pendaftaran',
            'durationLabel' => 'Durasi magang',
            'categoryLabel' => 'Kategori divisi',
            'backToPortal' => 'Kembali ke portal magang',
            'notFoundTitle' => 'Divisi tidak ditemukan',
            'notFoundDescription' => 'Divisi yang Anda cari tidak tersedia pada portal ini. Kembali ke daftar divisi untuk melihat pilihan yang ada.',
            'closedLabel' => 'Status pendaftaran',
            'applyTitle' => 'Ajukan permohonan magang',
        ];
    }
}
