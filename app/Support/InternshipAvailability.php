<?php

namespace App\Support;

use App\Models\Internship\InternshipDivision;
use App\Models\Internship\InternshipParticipant;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * Computes division availability from actual participant records.
 * This is the single source of truth for capacity, shared by the public
 * portal, the division CMS and the approval workflow.
 */
class InternshipAvailability
{
    public const STATUS_AVAILABLE = 'available';

    public const STATUS_LIMITED = 'limited';

    public const STATUS_FULL = 'full';

    public const STATUS_CLOSED = 'closed';

    public const STATUS_LABELS = [
        self::STATUS_AVAILABLE => 'Tersedia',
        self::STATUS_LIMITED => 'Terbatas',
        self::STATUS_FULL => 'Penuh',
        self::STATUS_CLOSED => 'Ditutup',
    ];

    public const STATUS_DESCRIPTIONS = [
        self::STATUS_AVAILABLE => 'Dua slot atau lebih dapat diajukan saat ini.',
        self::STATUS_LIMITED => 'Tersisa satu slot yang dapat diajukan saat ini.',
        self::STATUS_FULL => 'Seluruh slot sedang terisi. Slot berikutnya diperkirakan tersedia sesuai jadwal selesai peserta aktif.',
        self::STATUS_CLOSED => 'Divisi tidak menerima peserta magang baru untuk sementara.',
    ];

    /**
     * Number of participants occupying a slot on a given date.
     */
    public function occupied(InternshipDivision $division, ?CarbonImmutable $reference = null): int
    {
        $reference ??= CarbonImmutable::today();

        return InternshipParticipant::query()
            ->where('internship_division_id', $division->id)
            ->occupying($reference->toDateString())
            ->count();
    }

    /**
     * Remaining slots. Closed divisions always report 0 available.
     */
    public function available(InternshipDivision $division, ?CarbonImmutable $reference = null): int
    {
        if (! $this->isAccepting($division)) {
            return 0;
        }

        return max(0, $division->quota - $this->occupied($division, $reference));
    }

    /**
     * A division accepts applications when it is both visible and open.
     * Both columns are NOT NULL with a true default, so a null value only means
     * the attribute was not loaded by a partial select; treat that as open
     * instead of silently reporting the division as closed.
     */
    public function isAccepting(InternshipDivision $division): bool
    {
        return $division->is_active !== false && $division->is_accepting !== false;
    }

    public function status(InternshipDivision $division, ?CarbonImmutable $reference = null): string
    {
        if (! $this->isAccepting($division)) {
            return self::STATUS_CLOSED;
        }

        $available = $this->available($division, $reference);

        return match (true) {
            $available >= 2 => self::STATUS_AVAILABLE,
            $available === 1 => self::STATUS_LIMITED,
            default => self::STATUS_FULL,
        };
    }

    /**
     * Future availability derived from the end dates of active placements.
     * Same-day endings are grouped; cumulative totals never exceed the quota.
     */
    public function timeline(InternshipDivision $division, ?CarbonImmutable $reference = null): array
    {
        $reference ??= CarbonImmutable::today();

        if (! $this->isAccepting($division)) {
            return [];
        }

        $endDates = InternshipParticipant::query()
            ->where('internship_division_id', $division->id)
            ->occupying($reference->toDateString())
            ->whereDate('end_date', '>', $reference->toDateString())
            ->selectRaw('end_date::date as end_date, count(*) as total')
            ->groupBy('end_date')
            ->orderBy('end_date')
            ->get();

        $projected = $this->available($division, $reference);

        return $endDates->map(function ($row) use ($division, &$projected): array {
            $count = (int) $row->total;
            $projected = min($division->quota, $projected + $count);
            $date = CarbonImmutable::parse($row->end_date);

            return [
                'iso' => $date->toDateString(),
                'label' => $this->longDate($date),
                'shortLabel' => $this->shortDate($date),
                'slots' => $count,
                'availableAfter' => $projected,
            ];
        })->all();
    }

    /**
     * Full summary consumed by the division cards and detail pages.
     */
    public function summarize(InternshipDivision $division, ?CarbonImmutable $reference = null): array
    {
        $reference ??= CarbonImmutable::today();
        $status = $this->status($division, $reference);
        $timeline = $this->timeline($division, $reference);

        return [
            'id' => $division->id,
            'key' => $division->key,
            'slug' => $division->slug,
            'name' => $division->name,
            'category' => $division->category,
            'icon' => $division->icon,
            'summary' => $division->summary,
            'description' => $division->description,
            'duration' => $division->duration,
            'capacity' => $division->quota,
            'occupied' => $this->occupied($division, $reference),
            'available' => $this->available($division, $reference),
            'availability' => $status,
            'statusLabel' => self::STATUS_LABELS[$status],
            'statusDescription' => self::STATUS_DESCRIPTIONS[$status],
            'isAccepting' => $this->isAccepting($division),
            'closedNote' => $division->closed_note,
            'activities' => $division->activities->pluck('description')->all(),
            'requirements' => $division->requirements->pluck('description')->all(),
            'timeline' => $timeline,
            'nextAvailability' => $timeline[0] ?? null,
        ];
    }

    /**
     * Portal totals across active divisions.
     */
    public function totals(Collection $summaries): array
    {
        return [
            'divisions' => $summaries->count(),
            'capacity' => $summaries->sum('capacity'),
            'occupied' => $summaries->sum('occupied'),
            'available' => $summaries->sum('available'),
        ];
    }

    public function longDate(CarbonImmutable $date): string
    {
        return $date->locale('id')->translatedFormat('j F Y');
    }

    public function shortDate(CarbonImmutable $date): string
    {
        return $date->locale('id')->translatedFormat('j M Y');
    }
}
