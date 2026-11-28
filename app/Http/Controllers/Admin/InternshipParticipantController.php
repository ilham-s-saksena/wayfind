<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Internship\InternshipParticipant;
use App\Support\LandingImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InternshipParticipantController extends Controller
{
    public function update(Request $request, InternshipParticipant $participant, LandingImage $images): RedirectResponse
    {
        $validated = $request->validate([
            'display_name' => ['required', 'string', 'max:120'],
            'full_name' => ['nullable', 'string', 'max:200'],
            'institution' => ['required', 'string', 'max:200'],
            'major' => ['nullable', 'string', 'max:150'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'status' => ['required', Rule::in(InternshipParticipant::STATUSES)],
            'photo' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_photo' => ['boolean'],
        ]);

        $participant->update([
            'display_name' => $validated['display_name'],
            'full_name' => $validated['full_name'] ?? null,
            'institution' => $validated['institution'],
            'major' => $validated['major'] ?? null,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'status' => $validated['status'],
            'photo_path' => $images->resolve(
                $request->file('photo'),
                $participant->photo_path,
                $request->boolean('remove_photo'),
            ),
        ]);

        return back()->with('success', 'Data peserta magang diperbarui.');
    }

    public function destroy(InternshipParticipant $participant, LandingImage $images): RedirectResponse
    {
        $images->delete($participant->photo_path);
        $participant->delete();

        return back()->with('success', 'Peserta magang dihapus.');
    }
}
