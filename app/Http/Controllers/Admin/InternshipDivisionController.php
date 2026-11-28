<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Internship\InternshipDivision;
use App\Models\Internship\InternshipDocumentRequirement;
use App\Support\InternshipAvailability;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class InternshipDivisionController extends Controller
{
    public function __construct(private InternshipAvailability $availability) {}

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePayload($request);

        DB::transaction(function () use ($validated): void {
            $division = InternshipDivision::create([
                ...$this->attributes($validated),
                'key' => $validated['key'] ?? (string) Str::uuid(),
                'slug' => $validated['slug'] ?? Str::slug($validated['name']),
                'sort_order' => InternshipDivision::max('sort_order') + 1,
            ]);

            $this->syncLines($division, $validated['activities'] ?? [], 'activities');
            $this->syncLines($division, $validated['requirements'] ?? [], 'requirements');
            $this->syncDocuments($division, $validated['documents'] ?? $this->defaultDocuments());
        });

        return back()->with('success', 'Divisi magang ditambahkan.');
    }

    public function update(Request $request, InternshipDivision $division): RedirectResponse
    {
        $validated = $this->validatePayload($request, $division);

        $occupied = $this->availability->occupied($division);

        if ((int) $validated['quota'] < $occupied) {
            throw ValidationException::withMessages([
                'quota' => "Kuota tidak boleh lebih kecil dari jumlah peserta aktif saat ini ({$occupied}).",
            ]);
        }

        DB::transaction(function () use ($validated, $division): void {
            $division->update([
                ...$this->attributes($validated),
                'slug' => $validated['slug'] ?? $division->slug,
                'sort_order' => $validated['sort_order'] ?? $division->sort_order,
            ]);

            if (array_key_exists('activities', $validated)) {
                $division->activities()->delete();
                $this->syncLines($division, $validated['activities'] ?? [], 'activities');
            }

            if (array_key_exists('requirements', $validated)) {
                $division->requirements()->delete();
                $this->syncLines($division, $validated['requirements'] ?? [], 'requirements');
            }

            if (array_key_exists('documents', $validated)) {
                $this->syncDocuments($division, $validated['documents'] ?? []);
            }
        });

        return back()->with('success', 'Divisi magang diperbarui.');
    }

    public function toggle(Request $request, InternshipDivision $division): RedirectResponse
    {
        $field = $request->validate([
            'field' => ['required', Rule::in(['is_active', 'is_accepting'])],
        ])['field'];

        $division->update([$field => ! $division->{$field}]);

        return back()->with('success', 'Status divisi diperbarui.');
    }

    public function reorder(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['string', 'exists:internship_divisions,id'],
        ]);

        DB::transaction(function () use ($validated): void {
            foreach ($validated['ids'] as $index => $id) {
                InternshipDivision::whereKey($id)->update(['sort_order' => $index]);
            }
        });

        return back()->with('success', 'Urutan divisi diperbarui.');
    }

    public function destroy(InternshipDivision $division): RedirectResponse
    {
        if ($division->participants()->exists()) {
            throw ValidationException::withMessages([
                'division' => 'Divisi masih memiliki peserta. Nonaktifkan divisi alih-alih menghapusnya.',
            ]);
        }

        if ($division->applications()->exists()) {
            throw ValidationException::withMessages([
                'division' => 'Divisi masih memiliki data pengajuan sehingga tidak dapat dihapus.',
            ]);
        }

        $division->delete();

        return back()->with('success', 'Divisi magang dihapus.');
    }

    protected function validatePayload(Request $request, ?InternshipDivision $division = null): array
    {
        return $request->validate([
            'key' => ['nullable', 'string', 'max:100', 'alpha_dash', Rule::unique('internship_divisions', 'key')->ignore($division?->id)],
            'slug' => ['nullable', 'string', 'max:120', 'alpha_dash', Rule::unique('internship_divisions', 'slug')->ignore($division?->id)],
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:100'],
            'icon' => ['nullable', 'string', 'max:40'],
            'summary' => ['required', 'string', 'max:500'],
            'description' => ['required', 'string', 'max:3000'],
            'duration' => ['nullable', 'string', 'max:60'],
            'quota' => ['required', 'integer', 'min:0', 'max:100'],
            'is_accepting' => ['boolean'],
            'is_active' => ['boolean'],
            'closed_note' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'activities' => ['nullable', 'array'],
            'activities.*' => ['required', 'string', 'max:500'],
            'requirements' => ['nullable', 'array'],
            'requirements.*' => ['required', 'string', 'max:500'],
            'documents' => ['nullable', 'array'],
            'documents.*.key' => ['required', 'string', 'max:50', 'alpha_dash'],
            'documents.*.label' => ['required', 'string', 'max:150'],
            'documents.*.description' => ['nullable', 'string', 'max:300'],
            'documents.*.required' => ['boolean'],
        ]);
    }

    protected function attributes(array $validated): array
    {
        return [
            'name' => $validated['name'],
            'category' => $validated['category'],
            'icon' => $validated['icon'] ?? 'briefcase',
            'summary' => $validated['summary'],
            'description' => $validated['description'],
            'duration' => $validated['duration'] ?? null,
            'quota' => (int) $validated['quota'],
            'is_accepting' => (bool) ($validated['is_accepting'] ?? true),
            'is_active' => (bool) ($validated['is_active'] ?? true),
            'closed_note' => $validated['closed_note'] ?? null,
        ];
    }

    protected function syncLines(InternshipDivision $division, array $lines, string $relation): void
    {
        foreach (array_values($lines) as $index => $line) {
            $division->{$relation}()->create([
                'description' => $line,
                'sort_order' => $index,
            ]);
        }
    }

    protected function syncDocuments(InternshipDivision $division, array $documents): void
    {
        $keptKeys = [];

        foreach (array_values($documents) as $index => $document) {
            $keptKeys[] = $document['key'];

            InternshipDocumentRequirement::updateOrCreate(
                ['internship_division_id' => $division->id, 'key' => $document['key']],
                [
                    'label' => $document['label'],
                    'description' => $document['description'] ?? null,
                    'is_required' => (bool) ($document['required'] ?? true),
                    'sort_order' => $index,
                ],
            );
        }

        $division->documentRequirements()->whereNotIn('key', $keptKeys ?: ['__none__'])->delete();
    }

    protected function defaultDocuments(): array
    {
        return [
            ['key' => 'cv', 'label' => 'Curriculum Vitae (CV)', 'description' => 'CV ringkas terbaru, maksimal 4 MB.', 'required' => true],
            ['key' => 'kartu_pelajar', 'label' => 'Kartu Pelajar / KTM', 'description' => 'Kartu identitas mahasiswa atau siswa yang masih berlaku.', 'required' => true],
            ['key' => 'surat_pengantar', 'label' => 'Surat Pengantar Institusi', 'description' => 'Surat resmi dari kampus atau sekolah.', 'required' => true],
            ['key' => 'transkrip', 'label' => 'Transkrip / Rapor', 'description' => 'Transkrip nilai atau rapor terakhir.', 'required' => false],
            ['key' => 'portofolio', 'label' => 'Portofolio', 'description' => 'Karya relevan, bila diminta divisi.', 'required' => false],
        ];
    }
}
