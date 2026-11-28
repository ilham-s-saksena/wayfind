<?php

namespace Database\Seeders;

use App\Models\Internship\InternshipDivision;
use App\Models\Internship\InternshipDocumentRequirement;
use App\Models\Internship\InternshipParticipant;
use Illuminate\Database\Seeder;

/**
 * Migrates the former resources/js/data/internship.js content into the database.
 * Keyed on stable identifiers so repeated runs never duplicate records.
 */
class InternshipSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->divisions() as $index => $definition) {
            $division = InternshipDivision::updateOrCreate(
                ['key' => $definition['key']],
                [
                    'slug' => $definition['slug'],
                    'name' => $definition['name'],
                    'category' => $definition['category'],
                    'icon' => $definition['icon'],
                    'summary' => $definition['summary'],
                    'description' => $definition['description'],
                    'duration' => $definition['duration'],
                    'quota' => $definition['quota'],
                    'is_accepting' => $definition['is_accepting'],
                    'closed_note' => $definition['closed_note'] ?? null,
                    'sort_order' => $index,
                    'is_active' => true,
                ],
            );

            $this->syncLines($division->activities(), $definition['activities']);
            $this->syncLines($division->requirements(), $definition['requirements']);
            $this->syncDocumentRequirements($division, $definition['documents']);

            foreach ($definition['participants'] as $participant) {
                InternshipParticipant::updateOrCreate(
                    [
                        'internship_division_id' => $division->id,
                        'display_name' => $participant['display_name'],
                    ],
                    [
                        'institution' => $participant['institution'],
                        'major' => $participant['major'] ?? null,
                        'start_date' => $participant['start_date'],
                        'end_date' => $participant['end_date'],
                        'status' => 'active',
                    ],
                );
            }
        }
    }

    protected function syncLines($relation, array $lines): void
    {
        foreach ($lines as $order => $line) {
            $relation->updateOrCreate(
                ['description' => $line],
                ['sort_order' => $order],
            );
        }
    }

    protected function syncDocumentRequirements(InternshipDivision $division, array $documents): void
    {
        foreach ($documents as $order => $document) {
            InternshipDocumentRequirement::updateOrCreate(
                ['internship_division_id' => $division->id, 'key' => $document['key']],
                [
                    'label' => $document['label'],
                    'description' => $document['description'] ?? null,
                    'is_required' => $document['required'],
                    'sort_order' => $order,
                ],
            );
        }
    }

    protected function divisions(): array
    {
        $standardDocuments = [
            ['key' => 'cv', 'label' => 'Curriculum Vitae (CV)', 'description' => 'CV ringkas terbaru, maksimal 4 MB.', 'required' => true],
            ['key' => 'kartu_pelajar', 'label' => 'Kartu Pelajar / KTM', 'description' => 'Kartu identitas mahasiswa atau siswa yang masih berlaku.', 'required' => true],
            ['key' => 'surat_pengantar', 'label' => 'Surat Pengantar Institusi', 'description' => 'Surat resmi dari kampus atau sekolah.', 'required' => true],
            ['key' => 'transkrip', 'label' => 'Transkrip / Rapor', 'description' => 'Transkrip nilai atau rapor terakhir.', 'required' => false],
            ['key' => 'portofolio', 'label' => 'Portofolio', 'description' => 'Karya relevan, bila diminta divisi.', 'required' => false],
        ];

        return [
            [
                'key' => 'teknik-transmisi',
                'slug' => 'teknik-transmisi',
                'name' => 'Teknik & Transmisi',
                'category' => 'Teknik Penyiaran',
                'icon' => 'broadcast',
                'summary' => 'Operasi pemancar, pemeliharaan peralatan studio, dan pemantauan kualitas siaran.',
                'description' => 'Divisi Teknik & Transmisi memastikan siaran TVRI Kalimantan Barat tersampaikan dengan kualitas yang stabil, mulai dari perangkat studio hingga pemancar dan jaringan distribusi siaran.',
                'duration' => '3 bulan',
                'quota' => 4,
                'is_accepting' => true,
                'activities' => [
                    'Pendampingan pemantauan kualitas sinyal dan operasi pemancar.',
                    'Pemeriksaan rutin peralatan studio, audio, dan video.',
                    'Pencatatan gangguan teknis serta pendampingan penanganannya.',
                    'Pengenalan alur distribusi siaran dan koordinasi dengan tim produksi.',
                ],
                'requirements' => [
                    'Mahasiswa aktif D3/D4/S1 bidang teknik elektro, telekomunikasi, atau bidang terkait.',
                    'Bersedia mengikuti jadwal operasional, termasuk shift bila diperlukan.',
                    'Memahami dasar-dasar elektronika dan peralatan penyiaran.',
                    'Melampirkan surat pengantar dari kampus dan CV ringkas.',
                ],
                'documents' => $standardDocuments,
                'participants' => [
                    ['display_name' => 'Aditya P.', 'institution' => 'Politeknik Negeri Pontianak', 'start_date' => '2026-09-01', 'end_date' => '2026-12-10'],
                    ['display_name' => 'Rizky H.', 'institution' => 'SMK Negeri 1 Pontianak', 'start_date' => '2026-10-05', 'end_date' => '2026-12-18'],
                    ['display_name' => 'Nadia S.', 'institution' => 'Universitas Tanjungpura', 'start_date' => '2026-08-15', 'end_date' => '2027-01-05'],
                    ['display_name' => 'Fajar R.', 'institution' => 'Politeknik Negeri Pontianak', 'start_date' => '2026-11-02', 'end_date' => '2026-12-18'],
                ],
            ],
            [
                'key' => 'produksi-siaran',
                'slug' => 'produksi-siaran',
                'name' => 'Produksi Siaran',
                'category' => 'Produksi',
                'icon' => 'production',
                'summary' => 'Perencanaan dan pelaksanaan produksi program, dari praproduksi hingga siaran.',
                'description' => 'Divisi Produksi Siaran menangani perencanaan, pengambilan gambar, dan penyuntingan program, serta memastikan setiap produksi berjalan sesuai standar penyiaran publik.',
                'duration' => '3 bulan',
                'quota' => 5,
                'is_accepting' => true,
                'activities' => [
                    'Pendampingan penulisan rundown dan konsep program.',
                    'Pengenalan kerja kamera, tata cahaya, dan tata suara di studio.',
                    'Pendampingan proses penyuntingan dan penyelesaian program.',
                    'Observasi koordinasi tim produksi saat siaran langsung.',
                ],
                'requirements' => [
                    'Mahasiswa aktif D3/S1 bidang penyiaran, komunikasi, atau bidang terkait.',
                    'Bersedia bekerja dalam tim dengan jadwal produksi yang dinamis.',
                    'Memiliki minat pada produksi televisi dan bercerita secara visual.',
                    'Melampirkan surat pengantar dan portofolio bila tersedia.',
                ],
                'documents' => $standardDocuments,
                'participants' => [
                    ['display_name' => 'Bunga L.', 'institution' => 'Universitas Tanjungpura', 'start_date' => '2026-09-15', 'end_date' => '2026-12-15'],
                    ['display_name' => 'Yosef K.', 'institution' => 'Politeknik Negeri Pontianak', 'start_date' => '2026-10-01', 'end_date' => '2026-12-22'],
                    ['display_name' => 'Salsabila R.', 'institution' => 'Universitas Muhammadiyah Pontianak', 'start_date' => '2026-11-03', 'end_date' => '2027-01-12'],
                ],
            ],
            [
                'key' => 'pemberitaan',
                'slug' => 'pemberitaan',
                'name' => 'Pemberitaan',
                'category' => 'Redaksi & Jurnalistik',
                'icon' => 'news',
                'summary' => 'Peliputan, penulisan berita, dan pengelolaan konten jurnalistik daerah.',
                'description' => 'Divisi Pemberitaan mengelola peliputan peristiwa di Kalimantan Barat, penulisan naskah berita, serta penyusunan konten jurnalistik yang akurat dan berimbang.',
                'duration' => '3 bulan',
                'quota' => 6,
                'is_accepting' => true,
                'activities' => [
                    'Pendampingan peliputan dan wawancara di lapangan.',
                    'Penulisan naskah berita serta penyuntingan bahan gambar.',
                    'Pengenalan alur verifikasi dan etika pemberitaan.',
                    'Observasi penyusunan program berita harian.',
                ],
                'requirements' => [
                    'Mahasiswa aktif bidang jurnalistik, komunikasi, atau bidang terkait.',
                    'Memiliki kemampuan menulis dan berkomunikasi yang baik.',
                    'Bersedia mengikuti jadwal liputan di lapangan.',
                    'Melampirkan surat pengantar, CV, dan contoh tulisan bila ada.',
                ],
                'documents' => $standardDocuments,
                'participants' => [
                    ['display_name' => 'Andika S.', 'institution' => 'Universitas Tanjungpura', 'start_date' => '2026-09-01', 'end_date' => '2026-12-08'],
                    ['display_name' => 'Maria G.', 'institution' => 'Universitas Panca Bhakti', 'start_date' => '2026-09-01', 'end_date' => '2026-12-08'],
                    ['display_name' => 'Rian M.', 'institution' => 'Politeknik Negeri Pontianak', 'start_date' => '2026-10-12', 'end_date' => '2026-12-08'],
                    ['display_name' => 'Lestari W.', 'institution' => 'IAIN Pontianak', 'start_date' => '2026-10-20', 'end_date' => '2027-01-20'],
                    ['display_name' => 'Dimas F.', 'institution' => 'Universitas Tanjungpura', 'start_date' => '2026-11-10', 'end_date' => '2027-01-20'],
                ],
            ],
            [
                'key' => 'multimedia-it',
                'slug' => 'multimedia-it',
                'name' => 'Multimedia & IT',
                'category' => 'Multimedia & Teknologi',
                'icon' => 'multimedia',
                'summary' => 'Pengelolaan konten digital, desain grafis, dan dukungan sistem informasi.',
                'description' => 'Divisi Multimedia & IT mendukung penyebaran konten TVRI Kalimantan Barat di kanal digital serta memastikan sistem informasi dan perangkat kerja berjalan dengan baik.',
                'duration' => '2 bulan',
                'quota' => 4,
                'is_accepting' => true,
                'activities' => [
                    'Pendampingan pengelolaan konten media sosial dan situs web.',
                    'Pembuatan materi visual untuk kebutuhan publikasi program.',
                    'Dukungan teknis dasar untuk perangkat dan jaringan kantor.',
                    'Pengenalan alur arsip digital dan pengelolaan aset media.',
                ],
                'requirements' => [
                    'Mahasiswa aktif bidang multimedia, desain, informatika, atau bidang terkait.',
                    'Menguasai dasar perangkat desain atau pengelolaan konten digital.',
                    'Teliti, komunikatif, dan mampu bekerja mandiri maupun dalam tim.',
                    'Melampirkan surat pengantar dan portofolio bila tersedia.',
                ],
                'documents' => $standardDocuments,
                'participants' => [
                    ['display_name' => 'Kevin W.', 'institution' => 'STMIK Pontianak', 'start_date' => '2026-10-01', 'end_date' => '2026-12-01'],
                    ['display_name' => 'Putri A.', 'institution' => 'Universitas Tanjungpura', 'start_date' => '2026-11-16', 'end_date' => '2027-02-10'],
                ],
            ],
            [
                'key' => 'administrasi',
                'slug' => 'administrasi',
                'name' => 'Administrasi',
                'category' => 'Umum & Keuangan',
                'icon' => 'administration',
                'summary' => 'Dukungan administrasi umum, kearsipan, dan tata kelola perkantoran.',
                'description' => 'Divisi Administrasi mendukung kelancaran kegiatan operasional TVRI Kalimantan Barat melalui pengelolaan dokumen, kearsipan, dan layanan administrasi internal.',
                'duration' => '2 bulan',
                'quota' => 3,
                'is_accepting' => true,
                'activities' => [
                    'Pendampingan pengelolaan dokumen dan kearsipan.',
                    'Pengenalan alur surat-menyurat dan administrasi internal.',
                    'Dukungan penyusunan laporan kegiatan sederhana.',
                    'Observasi tata kelola layanan umum dan keuangan.',
                ],
                'requirements' => [
                    'Siswa SMK atau mahasiswa aktif bidang administrasi, manajemen, atau terkait.',
                    'Teliti, rapi, dan terbiasa menggunakan aplikasi perkantoran.',
                    'Memiliki kemampuan komunikasi yang baik.',
                    'Melampirkan surat pengantar dan CV ringkas.',
                ],
                'documents' => $standardDocuments,
                'participants' => [
                    ['display_name' => 'Sri W.', 'institution' => 'SMK Negeri 1 Pontianak', 'start_date' => '2026-09-08', 'end_date' => '2026-12-30'],
                    ['display_name' => 'Bagas N.', 'institution' => 'Universitas Muhammadiyah Pontianak', 'start_date' => '2026-10-06', 'end_date' => '2027-01-15'],
                    ['display_name' => 'Intan P.', 'institution' => 'Politeknik Negeri Pontianak', 'start_date' => '2026-11-02', 'end_date' => '2027-01-15'],
                ],
            ],
            [
                'key' => 'program-konten',
                'slug' => 'program-konten',
                'name' => 'Program & Konten',
                'category' => 'Program & Kreatif',
                'icon' => 'program',
                'summary' => 'Perencanaan program, riset konten, dan pengembangan format tayangan.',
                'description' => 'Divisi Program & Konten merancang ide dan format tayangan yang relevan bagi masyarakat Kalimantan Barat, serta melakukan riset dan evaluasi program.',
                'duration' => '3 bulan',
                'quota' => 3,
                'is_accepting' => false,
                'closed_note' => 'Pendaftaran divisi ini ditutup sementara untuk gelombang saat ini. Pantau kembali portal untuk jadwal pembukaan berikutnya.',
                'activities' => [
                    'Pendampingan riset ide dan perencanaan program.',
                    'Pengenalan penyusunan proposal serta evaluasi tayangan.',
                    'Observasi koordinasi dengan tim produksi dan pemberitaan.',
                    'Dukungan dokumentasi kegiatan program.',
                ],
                'requirements' => [
                    'Mahasiswa aktif bidang komunikasi, sastra, atau bidang terkait.',
                    'Memiliki rasa ingin tahu dan kemampuan riset yang baik.',
                    'Mampu menuangkan ide dalam tulisan yang jelas.',
                    'Melampirkan surat pengantar dan CV ringkas.',
                ],
                'documents' => $standardDocuments,
                'participants' => [
                    ['display_name' => 'Alya R.', 'institution' => 'Universitas Tanjungpura', 'start_date' => '2026-10-15', 'end_date' => '2027-01-08'],
                ],
            ],
        ];
    }
}
