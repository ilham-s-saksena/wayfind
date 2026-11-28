<?php

namespace App\Http\Controllers\Admin\Landing;

use App\Http\Controllers\Controller;
use App\Models\Landing\LandingScheduleDay;
use App\Models\Landing\LandingScheduleItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ScheduleController extends Controller
{
    public function storeDay(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:100'],
            'is_active' => ['boolean'],
        ]);

        LandingScheduleDay::create([
            'key' => (string) Str::uuid(),
            'label' => $validated['label'],
            'is_active' => (bool) ($validated['is_active'] ?? true),
            'sort_order' => LandingScheduleDay::max('sort_order') + 1,
        ]);

        return back()->with('success', 'Hari jadwal ditambahkan.');
    }

    public function updateDay(Request $request, LandingScheduleDay $day): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:100'],
            'is_active' => ['boolean'],
        ]);

        $day->update([
            'label' => $validated['label'],
            'is_active' => (bool) ($validated['is_active'] ?? true),
        ]);

        return back()->with('success', 'Hari jadwal diperbarui.');
    }

    public function destroyDay(LandingScheduleDay $day): RedirectResponse
    {
        $day->delete();

        return back()->with('success', 'Hari jadwal dihapus.');
    }

    public function storeItem(Request $request, LandingScheduleDay $day): RedirectResponse
    {
        $validated = $this->validateItem($request);

        $day->items()->create([
            ...$validated,
            'sort_order' => $validated['sort_order'] ?? (LandingScheduleItem::where('landing_schedule_day_id', $day->id)->max('sort_order') + 1),
        ]);

        return back()->with('success', 'Acara jadwal ditambahkan.');
    }

    public function updateItem(Request $request, LandingScheduleItem $item): RedirectResponse
    {
        $validated = $this->validateItem($request);

        $item->update($validated);

        return back()->with('success', 'Acara jadwal diperbarui.');
    }

    public function destroyItem(LandingScheduleItem $item): RedirectResponse
    {
        $item->delete();

        return back()->with('success', 'Acara jadwal dihapus.');
    }

    public function reorderItems(Request $request, LandingScheduleDay $day): RedirectResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['string', 'exists:landing_schedule_items,id'],
        ]);

        DB::transaction(function () use ($validated, $day): void {
            foreach ($validated['ids'] as $index => $id) {
                LandingScheduleItem::where('landing_schedule_day_id', $day->id)
                    ->whereKey($id)
                    ->update(['sort_order' => $index]);
            }
        });

        return back()->with('success', 'Urutan acara diperbarui.');
    }

    protected function validateItem(Request $request): array
    {
        return $request->validate([
            'time' => ['required', 'date_format:H:i'],
            'title' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }
}
