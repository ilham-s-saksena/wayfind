<?php

namespace App\Http\Controllers\Admin\Landing;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LandingProgramRequest;
use App\Models\Landing\LandingProgram;
use App\Support\LandingImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProgramController extends Controller
{
    public function store(LandingProgramRequest $request, LandingImage $images): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($request, $validated, $images): void {
            LandingProgram::create([
                ...$this->attributes($validated),
                'key' => $validated['key'] ?? (string) Str::uuid(),
                'image_path' => $images->resolve($request->file('image'), null, false),
                'fallback_image_path' => $images->resolve($request->file('fallback_image'), null, false),
                'sort_order' => $validated['sort_order'] ?? (LandingProgram::max('sort_order') + 1),
            ]);
        });

        return back()->with('success', 'Program berhasil ditambahkan.');
    }

    public function update(LandingProgramRequest $request, LandingProgram $program, LandingImage $images): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($request, $validated, $program, $images): void {
            $program->update([
                ...$this->attributes($validated),
                'image_path' => $images->resolve($request->file('image'), $program->image_path, $request->boolean('remove_image')),
                'fallback_image_path' => $images->resolve($request->file('fallback_image'), $program->fallback_image_path, $request->boolean('remove_fallback_image')),
                'sort_order' => $validated['sort_order'] ?? $program->sort_order,
            ]);
        });

        return back()->with('success', 'Program berhasil diperbarui.');
    }

    public function destroy(LandingProgram $program, LandingImage $images): RedirectResponse
    {
        DB::transaction(function () use ($program, $images): void {
            $images->delete($program->image_path);
            $images->delete($program->fallback_image_path);
            $program->delete();
        });

        return back()->with('success', 'Program berhasil dihapus.');
    }

    public function toggle(LandingProgram $program): RedirectResponse
    {
        $program->update(['is_active' => ! $program->is_active]);

        return back()->with('success', 'Status program diperbarui.');
    }

    public function reorder(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['string', 'exists:landing_programs,id'],
        ]);

        DB::transaction(function () use ($validated): void {
            foreach ($validated['ids'] as $index => $id) {
                LandingProgram::whereKey($id)->update(['sort_order' => $index]);
            }
        });

        return back()->with('success', 'Urutan program diperbarui.');
    }

    protected function attributes(array $validated): array
    {
        return [
            'title' => $validated['title'],
            'category' => $validated['category'],
            'description' => $validated['description'] ?? null,
            'image_alt' => $validated['image_alt'] ?? null,
            'is_active' => (bool) ($validated['is_active'] ?? true),
        ];
    }
}
