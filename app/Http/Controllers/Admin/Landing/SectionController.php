<?php

namespace App\Http\Controllers\Admin\Landing;

use App\Http\Controllers\Controller;
use App\Models\Landing\LandingSection;
use App\Support\LandingImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SectionController extends Controller
{
    public function update(Request $request, LandingSection $section, LandingImage $images): RedirectResponse
    {
        $validated = $request->validate([
            'eyebrow' => ['nullable', 'string', 'max:255'],
            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'more_label' => ['nullable', 'string', 'max:255'],
            'more_href' => ['nullable', 'string', 'max:255'],
            'empty_title' => ['nullable', 'string', 'max:255'],
            'empty_message' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['boolean'],
            'meta' => ['nullable', 'array'],
            'meta.status' => ['nullable', 'string', 'max:100'],
            'meta.stream_url' => ['nullable', 'string', 'max:255'],
            'meta.action_label' => ['nullable', 'string', 'max:100'],
            'meta.availability_note' => ['nullable', 'string', 'max:500'],
            'meta.image_alt' => ['nullable', 'string', 'max:255'],
            'meta.timezone' => ['nullable', 'string', 'max:100'],
            'meta.note' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'image_alt' => ['nullable', 'string', 'max:255'],
        ]);

        $meta = [...($section->meta ?? []), ...($validated['meta'] ?? [])];

        $resolved = $images->resolve($request->file('image'), $meta['image_path'] ?? null, $request->boolean('remove_image'));

        if ($resolved !== null) {
            $meta['image_path'] = $resolved;
        } else {
            unset($meta['image_path']);
        }

        if (array_key_exists('image_alt', $validated)) {
            $meta['image_alt'] = $validated['image_alt'];
        }

        $section->update([
            'eyebrow' => $validated['eyebrow'] ?? null,
            'title' => $validated['title'] ?? null,
            'description' => $validated['description'] ?? null,
            'more_label' => $validated['more_label'] ?? null,
            'more_href' => $validated['more_href'] ?? null,
            'empty_title' => $validated['empty_title'] ?? null,
            'empty_message' => $validated['empty_message'] ?? null,
            'is_active' => $request->boolean('is_active', true),
            'meta' => $meta,
        ]);

        return back()->with('success', 'Bagian halaman berhasil diperbarui.');
    }
}
