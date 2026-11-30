<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Internship\InternshipCertificate;
use App\Models\Internship\InternshipParticipant;
use App\Services\Email\InternshipEmailNotifier;
use App\Support\InternshipCertificateService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class InternshipCertificateController extends Controller
{
    public function __construct(
        private InternshipCertificateService $certificates,
        private InternshipEmailNotifier $notifier,
    ) {}

    /**
     * Create or update the certificate for a participant.
     */
    public function store(Request $request, InternshipParticipant $participant): RedirectResponse
    {
        $validated = $request->validate([
            'issued_date' => ['required', 'date'],
            'evaluator_name' => ['required', 'string', 'max:150'],
            'achievements' => ['nullable', 'string', 'max:2000'],
            'remarks' => ['nullable', 'string', 'max:2000'],
            'scores' => ['required', 'array', 'min:1'],
            'scores.*.criteria' => ['required', 'string', 'max:150'],
            'scores.*.score' => ['required', 'integer', 'min:1', 'max:100'],
        ], [
            'scores.required' => 'Isi setidaknya satu kriteria penilaian.',
            'scores.*.criteria.required' => 'Nama kriteria wajib diisi.',
            'scores.*.score.required' => 'Nilai kriteria wajib diisi.',
            'scores.*.score.min' => 'Nilai minimal 1.',
            'scores.*.score.max' => 'Nilai maksimal 100.',
        ]);

        $certificate = $this->certificates->issue(
            $participant->load('division'),
            $validated,
            $validated['scores'],
            $request->user(),
        );

        $action = $certificate->wasRecentlyCreated ? 'diterbitkan' : 'diperbarui';

        $message = "Sertifikat {$certificate->certificate_number} berhasil {$action}. "
            .'Gunakan tombol "Kirim Sertifikat" untuk mengirimkannya ke email peserta.';

        return back()->with('success', $message);
    }

    /**
     * Email the certificate to the participant. Repeatable on purpose; every send
     * is logged separately and increments the certificate send counter.
     */
    public function send(InternshipParticipant $participant): RedirectResponse
    {
        $certificate = $participant->certificate;

        if (! $certificate) {
            throw ValidationException::withMessages([
                'certificate' => 'Terbitkan sertifikat terlebih dahulu sebelum mengirimkannya.',
            ]);
        }

        $email = $participant->application?->email;

        if (! $email) {
            throw ValidationException::withMessages([
                'certificate' => 'Peserta ini tidak memiliki alamat email yang terdaftar.',
            ]);
        }

        $this->notifier->certificateIssued($certificate);

        return back()->with('success', "Sertifikat diantrekan untuk dikirim ke {$email}.");
    }

    public function destroy(InternshipParticipant $participant): RedirectResponse
    {
        InternshipCertificate::query()
            ->where('internship_participant_id', $participant->id)
            ->first()
            ?->delete();

        return back()->with('success', 'Sertifikat dihapus. Anda dapat menerbitkannya kembali kapan saja.');
    }
}
