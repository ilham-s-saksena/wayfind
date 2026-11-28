<?php

namespace App\Http\Controllers\Admin\Landing;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LandingHeroSlideRequest;
use App\Models\Landing\LandingHeroSlide;
use App\Support\LandingImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class HeroController extends Controller
{
    public function store(LandingHeroSlideRequest $request, LandingImage $images): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($request, $validated, $images): void {
            $slide = LandingHeroSlide::create([
                'key' => $validated['key'] ?? (string) Str::uuid(),
                'eyebrow' => $validated['eyebrow'] ?? null,
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'image_alt' => $validated['image_alt'] ?? null,
                'image_path' => $images->resolve($request->file('image'), null, false),
                'is_active' => (bool) ($validated['is_active'] ?? true),
                'sort_order' => $validated['sort_order'] ?? (LandingHeroSlide::max('sort_order') + 1),
            ]);

            $this->syncActions($slide, $validated['actions'] ?? []);
        });

        return back()->with('success', 'Hero berhasil ditambahkan.');
    }

    public function update(LandingHeroSlideRequest $request, LandingHeroSlide $slide, LandingImage $images): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($request, $validated, $slide, $images): void {
            $slide->update([
                'eyebrow' => $validated['eyebrow'] ?? null,
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'image_alt' => $validated['image_alt'] ?? null,
                'image_path' => $images->resolve($request->file('image'), $slide->image_path, $request->boolean('remove_image')),
                'is_active' => (bool) ($validated['is_active'] ?? true),
                'sort_order' => $validated['sort_order'] ?? $slide->sort_order,
            ]);

            $this->syncActions($slide, $validated['actions'] ?? []);
        });

        return back()->with('success', 'Hero berhasil diperbarui.');
    }

    public function destroy(LandingHeroSlide $slide, LandingImage $images): RedirectResponse
    {
        DB::transaction(function () use ($slide, $images): void {
            $images->delete($slide->image_path);
            $slide->delete();
        });

        return back()->with('success', 'Hero berhasil dihapus.');
    }

    public function toggle(LandingHeroSlide $slide): RedirectResponse
    {
        $slide->update(['is_active' => ! $slide->is_active]);

        return back()->with('success', 'Status hero diperbarui.');
    }

    protected function syncActions(LandingHeroSlide $slide, array $actions): void
    {
        $slide->actions()->delete();

        foreach ($actions as $index => $action) {
            $slide->actions()->create([
                'label' => $action['label'],
                'url' => $action['url'],
                'variant' => $action['variant'],
                'icon' => $action['icon'],
                'sort_order' => $index,
            ]);
        }
    }
}
