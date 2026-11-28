<?php

namespace App\Http\Controllers;

use App\Models\Internship\InternshipApplication;
use App\Models\Internship\InternshipDivision;
use App\Models\Internship\InternshipParticipant;
use App\Models\Landing\LandingGalleryItem;
use App\Models\Landing\LandingNewsItem;
use App\Models\Landing\LandingProgram;
use App\Models\Landing\LandingScheduleDay;
use App\Support\InternshipAvailability;
use Carbon\Carbon;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Builds the admin dashboard entirely from database records: landing content
 * counts and listings plus the live internship figures.
 */
class DashboardController extends Controller
{
    public function __invoke(InternshipAvailability $availability): Response
    {
        $divisions = InternshipDivision::query()
            ->active()
            ->ordered()
            ->with(['activities', 'requirements'])
            ->get();

        $summaries = $divisions->map(fn (InternshipDivision $division) => $availability->summarize($division));

        $news = LandingNewsItem::query()->active()->ordered()->get();
        $programCount = LandingProgram::query()->active()->count();
        $galleryCount = LandingGalleryItem::query()->active()->count();

        $scheduleDays = LandingScheduleDay::query()
            ->active()
            ->with('items')
            ->orderBy('sort_order')
            ->get();

        $activeDays = $scheduleDays->count();
        $scheduleCount = $scheduleDays->sum(fn (LandingScheduleDay $day) => $day->items->count());
        $firstDay = $scheduleDays->first();

        $pendingApplications = InternshipApplication::query()
            ->whereIn('status', [InternshipApplication::STATUS_PENDING, InternshipApplication::STATUS_UNDER_REVIEW])
            ->count();

        $internshipTotals = [
            ...$availability->totals($summaries),
            'pendingApplications' => $pendingApplications,
            'participants' => InternshipParticipant::count(),
        ];

        return Inertia::render('Dashboard', [
            'summary' => [
                'stats' => [
                    ['id' => 'news', 'label' => 'Total Berita', 'value' => $news->count(), 'unit' => 'berita', 'trend' => $news->where('is_lead', true)->count().' berita utama', 'icon' => 'newspaper'],
                    ['id' => 'programs', 'label' => 'Program Siaran', 'value' => $programCount, 'unit' => 'program', 'trend' => 'Aktif di beranda', 'icon' => 'tv'],
                    ['id' => 'schedule', 'label' => 'Jadwal Siaran', 'value' => $scheduleCount, 'unit' => 'sesi', 'trend' => $activeDays.' hari aktif', 'icon' => 'calendar'],
                    ['id' => 'divisions', 'label' => 'Divisi Magang', 'value' => $internshipTotals['divisions'], 'unit' => 'divisi', 'trend' => $internshipTotals['available'].' slot tersedia', 'icon' => 'briefcase'],
                ],
                'activity' => [
                    [
                        'id' => 'news',
                        'title' => 'Berita dipublikasikan',
                        'detail' => $news->count().' berita aktif di halaman utama',
                        'actor' => 'Redaksi',
                        'time' => $this->lastUpdated(LandingNewsItem::query()->max('updated_at')),
                    ],
                    [
                        'id' => 'programs',
                        'title' => 'Program siaran diperbarui',
                        'detail' => $programCount.' program aktif',
                        'actor' => 'Tim Program',
                        'time' => $this->lastUpdated(LandingProgram::query()->max('updated_at')),
                    ],
                    [
                        'id' => 'gallery',
                        'title' => 'Galeri diperbarui',
                        'detail' => $galleryCount.' foto tampil di beranda',
                        'actor' => 'Tim Multimedia',
                        'time' => $this->lastUpdated(LandingGalleryItem::query()->max('updated_at')),
                    ],
                    [
                        'id' => 'internship',
                        'title' => 'Pengajuan magang masuk',
                        'detail' => $pendingApplications.' pengajuan menunggu tinjauan',
                        'actor' => 'Koordinator Magang',
                        'time' => $this->lastUpdated(InternshipApplication::query()->max('created_at')),
                    ],
                ],
                'latestNews' => $news->take(4)->map(fn (LandingNewsItem $item): array => [
                    'id' => $item->id,
                    'title' => $item->title,
                    'category' => $item->category,
                    'publishedAt' => $item->published_at?->locale('id')->translatedFormat('j F Y'),
                    'status' => 'Terbit',
                ])->all(),
                'schedule' => [
                    'day' => $firstDay?->label,
                    'items' => $firstDay
                        ? $firstDay->items->take(4)->map(fn ($item): array => [
                            'id' => $item->id,
                            'time' => $item->time,
                            'title' => $item->title,
                        ])->all()
                        : [],
                ],
            ],
            'internship' => [
                'totals' => $internshipTotals,
                'items' => $summaries->map(fn (array $division): array => [
                    'id' => $division['id'],
                    'name' => $division['name'],
                    'slug' => $division['slug'],
                    'status' => $division['availability'],
                    'statusLabel' => $division['statusLabel'],
                    'capacity' => $division['capacity'],
                    'occupied' => $division['occupied'],
                    'available' => $division['available'],
                ])->all(),
            ],
        ]);
    }

    /**
     * Format the most recent timestamp across a collection for the activity feed.
     */
    protected function lastUpdated(mixed $timestamp): ?string
    {
        if (! $timestamp) {
            return null;
        }

        return Carbon::parse($timestamp)->locale('id')->translatedFormat('j M Y · H.i').' WIB';
    }
}
