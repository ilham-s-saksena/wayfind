<?php

namespace App\Http\Controllers\Admin\Landing;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LandingGalleryRequest;
use App\Models\Landing\LandingGalleryItem;
use App\Support\LandingImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class GalleryController extends Controller
{
    public function store(LandingGalleryRequest $request, LandingImage $images): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($request, $validated, $images): void {
            LandingGalleryItem::create([
                'key' => $validated['key'] ?? (string) Str::uuid(),
                'alt' => $validated['alt'] ?? null,
                'caption' => $validated['caption'],
                'is_active' => (bool) ($validated['is_active'] ?? true),
                'image_path' => $images->resolve($request->file('image'), null, false),
                'fallback_image_path' => $images->resolve($request->file('fallback_image'), null, false),
                'sort_order' => $validated['sort_order'] ?? (LandingGalleryItem::max('sort_order') + 1),
            ]);
        });

        return back()->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function update(LandingGalleryRequest $request, LandingGalleryItem $item, LandingImage $images): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($request, $validated, $item, $images): void {
            $item->update([
                'alt' => $validated['alt'] ?? null,
                'caption' => $validated['caption'],
                'is_active' => (bool) ($validated['is_active'] ?? true),
                'image_path' => $images->resolve($request->file('image'), $item->image_path, $request->boolean('remove_image')),
                'fallback_image_path' => $images->resolve($request->file('fallback_image'), $item->fallback_image_path, $request->boolean('remove_fallback_image')),
                'sort_order' => $validated['sort_order'] ?? $item->sort_order,
            ]);
        });

        return back()->with('success', 'Foto galeri berhasil diperbarui.');
    }

    public function destroy(LandingGalleryItem $item, LandingImage $images): RedirectResponse
    {
        DB::transaction(function () use ($item, $images): void {
            $images->delete($item->image_path);
            $images->delete($item->fallback_image_path);
            $item->delete();
        });

        return back()->with('success', 'Foto galeri berhasil dihapus.');
    }

    public function toggle(LandingGalleryItem $item): RedirectResponse
    {
        $item->update(['is_active' => ! $item->is_active]);

        return back()->with('success', 'Status foto diperbarui.');
    }

    public function reorder(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['string', 'exists:landing_gallery_items,id'],
        ]);

        DB::transaction(function () use ($validated): void {
            foreach ($validated['ids'] as $index => $id) {
                LandingGalleryItem::whereKey($id)->update(['sort_order' => $index]);
            }
        });

        return back()->with('success', 'Urutan galeri diperbarui.');
    }
}
