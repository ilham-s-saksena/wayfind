<?php

namespace App\Http\Controllers\Admin\Landing;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LandingNewsRequest;
use App\Models\Landing\LandingNewsItem;
use App\Support\LandingImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    public function store(LandingNewsRequest $request, LandingImage $images): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($request, $validated, $images): void {
            $image = $images->resolve($request->file('image'), null, false);
            $fallback = $images->resolve($request->file('fallback_image'), null, false);

            LandingNewsItem::create([
                ...$this->attributes($validated),
                'key' => $validated['key'] ?? (string) Str::uuid(),
                'image_path' => $image,
                'fallback_image_path' => $fallback,
                'sort_order' => $validated['sort_order'] ?? (LandingNewsItem::max('sort_order') + 1),
            ]);

        });

        return back()->with('success', 'Berita berhasil ditambahkan.');
    }

    public function update(LandingNewsRequest $request, LandingNewsItem $news, LandingImage $images): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($request, $validated, $news, $images): void {
            $news->update([
                ...$this->attributes($validated),
                'image_path' => $images->resolve($request->file('image'), $news->image_path, $request->boolean('remove_image')),
                'fallback_image_path' => $images->resolve($request->file('fallback_image'), $news->fallback_image_path, $request->boolean('remove_fallback_image')),
                'sort_order' => $validated['sort_order'] ?? $news->sort_order,
            ]);

            $this->ensureSingleLead($news->is_lead ? $news->id : null);
        });

        return back()->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(LandingNewsItem $news, LandingImage $images): RedirectResponse
    {
        DB::transaction(function () use ($news, $images): void {
            $images->delete($news->image_path);
            $images->delete($news->fallback_image_path);
            $news->delete();
        });

        return back()->with('success', 'Berita berhasil dihapus.');
    }

    public function toggle(LandingNewsItem $news): RedirectResponse
    {
        $news->update(['is_active' => ! $news->is_active]);

        return back()->with('success', 'Status berita diperbarui.');
    }

    public function reorder(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['string', 'exists:landing_news_items,id'],
        ]);

        DB::transaction(function () use ($validated): void {
            foreach ($validated['ids'] as $index => $id) {
                LandingNewsItem::whereKey($id)->update(['sort_order' => $index]);
            }
        });

        return back()->with('success', 'Urutan berita diperbarui.');
    }

    protected function attributes(array $validated): array
    {
        return [
            'title' => $validated['title'],
            'category' => $validated['category'],
            'excerpt' => $validated['excerpt'] ?? null,
            'image_alt' => $validated['image_alt'] ?? null,
            'published_at' => $validated['published_at'] ?? null,
            'url' => $validated['url'] ?? null,
            'is_lead' => (bool) ($validated['is_lead'] ?? false),
            'is_active' => (bool) ($validated['is_active'] ?? true),
        ];
    }

    /**
     * Keep exactly one lead story. When a preferred record is supplied it wins,
     * otherwise the oldest lead is kept.
     */
    protected function ensureSingleLead(?string $preferredId = null): void
    {
        $leads = LandingNewsItem::query()->where('is_lead', true)->orderBy('created_at')->pluck('id');

        if ($leads->count() <= 1) {
            return;
        }

        $keep = $preferredId !== null && $leads->contains($preferredId) ? $preferredId : $leads->first();

        LandingNewsItem::whereKey($leads->reject(fn ($id) => $id === $keep)->all())->update(['is_lead' => false]);
    }
}
