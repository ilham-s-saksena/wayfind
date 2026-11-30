<?php

namespace Tests\Feature;

use App\Jobs\SendInternshipEmail;
use App\Mail\InternshipCertificateIssued;
use App\Models\EmailLog;
use App\Models\Internship\InternshipApplication;
use App\Models\Internship\InternshipCertificate;
use App\Models\Internship\InternshipCertificateScore;
use App\Models\Internship\InternshipParticipant;
use App\Models\User;
use App\Services\Certificate\CertificatePdfRenderer;
use App\Support\InternshipCertificateService;
use Database\Seeders\InternshipSeeder;
use Database\Seeders\LandingPageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class InternshipCertificateTest extends TestCase
{
    use RefreshDatabase;

    protected ?string $issuedParticipantId = null;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(LandingPageSeeder::class);
        $this->seed(InternshipSeeder::class);
    }

    /**
     * Build a participant that came through the application flow.
     */
    protected function approvedParticipant(): InternshipParticipant
    {
        $this->post('/magang/multimedia-it/daftar', [
            'full_name' => 'Sari Wulandari',
            'email' => 'sari@example.com',
            'phone_number' => '081200001111',
            'address' => 'Pontianak',
            'institution' => 'Universitas Tanjungpura',
            'education_level' => 'D4/S1',
            'major' => 'Ilmu Komunikasi',
            'start_date' => now()->addDays(5)->toDateString(),
            'end_date' => now()->addDays(95)->toDateString(),
            'motivation' => 'Ingin mengembangkan kemampuan produksi siaran publik.',
            'consent' => '1',
            'documents' => [
                'cv' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'),
                'kartu_pelajar' => UploadedFile::fake()->create('ktm.pdf', 100, 'application/pdf'),
                'surat_pengantar' => UploadedFile::fake()->create('surat.pdf', 100, 'application/pdf'),
            ],
        ]);

        $application = InternshipApplication::firstOrFail();
        $admin = User::factory()->create();

        $this->actingAs($admin)->patch("/admin/internship/applications/{$application->id}/status", ['status' => 'approved']);

        $participant = InternshipParticipant::where('internship_application_id', $application->id)->firstOrFail();

        // Certificates require a finished placement.
        $participant->update(['status' => InternshipParticipant::STATUS_COMPLETED]);

        return $participant;
    }

    protected function certificatePayload(array $overrides = []): array
    {
        return array_merge([
            'issued_date' => now()->toDateString(),
            'evaluator_name' => 'Kepala Divisi Multimedia',
            'achievements' => 'Membantu produksi 12 konten digital.',
            'remarks' => 'Inisiatif tinggi dan cepat beradaptasi.',
            'scores' => [
                ['criteria' => 'Kedisiplinan', 'score' => 90],
                ['criteria' => 'Kemampuan teknis', 'score' => 80],
            ],
        ], $overrides);
    }

    public function test_admin_can_issue_certificate_with_evaluation(): void
    {
        Storage::fake('local');
        Queue::fake();

        $participant = $this->approvedParticipant();
        $admin = User::where('email', '!=', null)->first();

        $this->actingAs($admin)
            ->post("/admin/internship/participants/{$participant->id}/certificate", $this->certificatePayload())
            ->assertRedirect();

        $certificate = InternshipCertificate::firstOrFail();

        $this->assertMatchesRegularExpression('/^SERT-MAG-\d{4}-\d{4}$/', $certificate->certificate_number);
        $this->assertSame('Sari Wulandari', $certificate->recipient_name);
        $this->assertSame('Multimedia & IT', $certificate->division_name);
        $this->assertEquals(85.0, (float) $certificate->final_score);
        $this->assertSame('Baik', $certificate->predicate);
        $this->assertCount(2, $certificate->scores);
        $this->assertSame('Membantu produksi 12 konten digital.', $certificate->achievements);

        // Issuing requires (and preserves) the completed status.
        $this->assertSame(InternshipParticipant::STATUS_COMPLETED, $participant->fresh()->status);
    }

    public function test_certificate_snapshots_placement_details(): void
    {
        Storage::fake('local');
        Queue::fake();

        $participant = $this->approvedParticipant();
        $admin = User::first();

        $this->actingAs($admin)->post("/admin/internship/participants/{$participant->id}/certificate", $this->certificatePayload());

        $certificate = InternshipCertificate::firstOrFail();
        $originalDivision = $certificate->division_name;

        // Later edits to the participant must not rewrite history.
        $participant->update(['institution' => 'Institusi Lain', 'end_date' => now()->toDateString()]);

        $this->assertSame('Universitas Tanjungpura', $certificate->fresh()->institution);
        $this->assertSame($originalDivision, $certificate->fresh()->division_name);
    }

    public function test_withdrawn_participant_cannot_receive_certificate(): void
    {
        Storage::fake('local');
        Queue::fake();

        $participant = $this->approvedParticipant();
        $participant->update(['status' => InternshipParticipant::STATUS_WITHDRAWN]);
        $admin = User::first();

        $this->actingAs($admin)
            ->post("/admin/internship/participants/{$participant->id}/certificate", $this->certificatePayload())
            ->assertSessionHasErrors('certificate');

        $this->assertSame(0, InternshipCertificate::count());
    }

    public function test_certificate_requires_at_least_one_criterion(): void
    {
        Storage::fake('local');
        Queue::fake();

        $participant = $this->approvedParticipant();
        $admin = User::first();

        $this->actingAs($admin)
            ->post("/admin/internship/participants/{$participant->id}/certificate", $this->certificatePayload(['scores' => []]))
            ->assertSessionHasErrors('scores');

        $this->assertSame(0, InternshipCertificate::count());
    }

    public function test_certificate_requires_completed_status(): void
    {
        Storage::fake('local');
        Queue::fake();

        $participant = $this->approvedParticipant();
        $participant->update(['status' => InternshipParticipant::STATUS_ACTIVE]);
        $admin = User::first();

        $this->actingAs($admin)
            ->post("/admin/internship/participants/{$participant->id}/certificate", $this->certificatePayload())
            ->assertSessionHasErrors('certificate');

        $this->assertSame(0, InternshipCertificate::count());
    }

    public function test_admin_can_preview_and_download_certificate_pdf(): void
    {
        Storage::fake('local');
        Queue::fake();

        $participant = $this->approvedParticipant();
        $admin = User::first();
        $this->actingAs($admin)->post("/admin/internship/participants/{$participant->id}/certificate", $this->certificatePayload());

        $certificate = InternshipCertificate::firstOrFail();

        $preview = $this->actingAs($admin)->get("/admin/internship/certificates/{$certificate->id}/preview");
        $preview->assertOk();
        $this->assertStringContainsString('application/pdf', $preview->headers->get('Content-Type'));
        $this->assertStringContainsString('inline', $preview->headers->get('Content-Disposition'));
        $this->assertStringStartsWith('%PDF-', $preview->getContent());

        $download = $this->actingAs($admin)->get("/admin/internship/certificates/{$certificate->id}/download");
        $download->assertOk();
        $this->assertStringContainsString('attachment', $download->headers->get('Content-Disposition'));
        $this->assertStringContainsString($certificate->certificate_number, $download->headers->get('Content-Disposition'));
    }

    public function test_certificate_pdf_requires_signed_url_or_admin(): void
    {
        Storage::fake('local');
        Queue::fake();

        $participant = $this->approvedParticipant();
        $this->actingAs(User::first())->post("/admin/internship/participants/{$participant->id}/certificate", $this->certificatePayload());
        $certificate = InternshipCertificate::firstOrFail();

        auth()->logout();

        // Unsigned public URL is rejected.
        $this->get("/sertifikat/{$certificate->id}/unduh")->assertForbidden();

        // Signed URL works for guests.
        $signed = URL::temporarySignedRoute(
            'internship.certificate.download',
            now()->addDay(),
            ['certificate' => $certificate->id],
        );

        $this->get($signed)->assertOk();
    }

    public function test_certificate_email_includes_pdf_attachment_and_download_link(): void
    {
        Storage::fake('local');
        Queue::fake();

        $participant = $this->approvedParticipant();
        $this->actingAs(User::first())->post("/admin/internship/participants/{$participant->id}/certificate", $this->certificatePayload());

        $certificate = InternshipCertificate::with('scores')->firstOrFail();
        $mail = new InternshipCertificateIssued($certificate);

        $attachments = $mail->attachments();
        $this->assertCount(1, $attachments);
        $this->assertSame('application/pdf', $attachments[0]->mime);

        $html = $mail->render();
        $this->assertStringContainsString('Unduh Sertifikat', $html);
        $this->assertStringContainsString('/sertifikat/'.$certificate->id.'/unduh', $html);
    }

    public function test_pdf_renders_one_page(): void
    {
        Storage::fake('local');
        Queue::fake();

        $participant = $this->approvedParticipant();
        $this->actingAs(User::first())->post("/admin/internship/participants/{$participant->id}/certificate", $this->certificatePayload());

        $certificate = InternshipCertificate::with('scores')->firstOrFail();
        $pdf = app(CertificatePdfRenderer::class)->render($certificate);

        $this->assertStringStartsWith('%PDF-', $pdf);
        $this->assertGreaterThan(10000, strlen($pdf));
        // A single-page A4 landscape certificate must not spill onto page 2.
        $this->assertSame(1, substr_count($pdf, '/Type /Page') - substr_count($pdf, '/Type /Pages'));
    }

    public function test_reissuing_updates_existing_certificate_instead_of_duplicating(): void
    {
        Storage::fake('local');
        Queue::fake();

        $participant = $this->approvedParticipant();
        $admin = User::first();

        $this->actingAs($admin)->post("/admin/internship/participants/{$participant->id}/certificate", $this->certificatePayload());
        $first = InternshipCertificate::firstOrFail();

        $this->actingAs($admin)->post("/admin/internship/participants/{$participant->id}/certificate", $this->certificatePayload([
            'scores' => [['criteria' => 'Kedisiplinan', 'score' => 96]],
            'remarks' => 'Revisi catatan.',
        ]));

        $this->assertSame(1, InternshipCertificate::count());
        $second = InternshipCertificate::firstOrFail();
        $this->assertSame($first->id, $second->id);
        $this->assertSame($first->certificate_number, $second->certificate_number);
        $this->assertEquals(96.0, (float) $second->final_score);
        $this->assertSame('Sangat Baik', $second->predicate);
        $this->assertSame(1, $second->scores()->count());
    }

    public function test_admin_can_email_certificate_and_resend(): void
    {
        Storage::fake('local');
        Queue::fake();

        $participant = $this->approvedParticipant();
        $admin = User::first();

        $this->actingAs($admin)->post("/admin/internship/participants/{$participant->id}/certificate", $this->certificatePayload());
        $certificate = InternshipCertificate::firstOrFail();

        $this->actingAs($admin)
            ->post("/admin/internship/participants/{$participant->id}/certificate/send")
            ->assertRedirect();

        Queue::assertPushed(SendInternshipEmail::class, fn (SendInternshipEmail $job) => $job->mailable === InternshipCertificateIssued::class
            && $job->certificateId === $certificate->id);

        $log = EmailLog::where('email_type', 'internship.certificate_issued')->firstOrFail();
        $this->assertSame('sari@example.com', $log->recipient_email);
        $this->assertSame($certificate->id, $log->related_id);
        $this->assertSame(1, $certificate->fresh()->send_count);

        // Resending is allowed and increments the counter.
        $this->actingAs($admin)->post("/admin/internship/participants/{$participant->id}/certificate/send");
        $this->assertSame(2, $certificate->fresh()->send_count);
        $this->assertSame(2, EmailLog::where('email_type', 'internship.certificate_issued')->count());
    }

    public function test_sending_without_certificate_fails_gracefully(): void
    {
        Storage::fake('local');
        Queue::fake();

        $participant = $this->approvedParticipant();
        $admin = User::first();

        $this->actingAs($admin)
            ->post("/admin/internship/participants/{$participant->id}/certificate/send")
            ->assertSessionHasErrors('certificate');

        Queue::assertNotPushed(SendInternshipEmail::class, fn (SendInternshipEmail $job) => $job->mailable === InternshipCertificateIssued::class);
    }

    public function test_certificate_email_contains_evaluation_details(): void
    {
        Storage::fake('local');
        Queue::fake();

        $participant = $this->approvedParticipant();
        $admin = User::first();
        $this->actingAs($admin)->post("/admin/internship/participants/{$participant->id}/certificate", $this->certificatePayload());

        $certificate = InternshipCertificate::with('scores')->firstOrFail();
        $html = (new InternshipCertificateIssued($certificate))->render();

        $this->assertStringContainsString('Sari Wulandari', $html);
        $this->assertStringContainsString($certificate->certificate_number, $html);
        $this->assertStringContainsString('Multimedia &amp; IT', $html);
        $this->assertStringContainsString('Kedisiplinan', $html);
        $this->assertStringContainsString('90 / 100', $html);
        $this->assertStringContainsString('85,00', $html);
        $this->assertStringContainsString('Baik', $html);
        $this->assertStringContainsString('Membantu produksi 12 konten digital', $html);
        $this->assertStringContainsString('Kepala Divisi Multimedia', $html);
        $this->assertStringContainsString('TVRI.svg', $html);
    }

    public function test_certificate_email_plain_text_variant(): void
    {
        Storage::fake('local');
        Queue::fake();

        $participant = $this->approvedParticipant();
        $admin = User::first();
        $this->actingAs($admin)->post("/admin/internship/participants/{$participant->id}/certificate", $this->certificatePayload());

        $certificate = InternshipCertificate::with('scores')->firstOrFail();
        $mail = new InternshipCertificateIssued($certificate);
        $text = view($mail->content()->text, $mail->content()->with)->render();

        $this->assertStringContainsString('Sari Wulandari', $text);
        $this->assertStringContainsString($certificate->certificate_number, $text);
        $this->assertStringContainsString('Kedisiplinan', $text);
        $this->assertStringNotContainsString('<table', $text);
    }

    public function test_participants_page_exposes_certificate_state(): void
    {
        Storage::fake('local');
        Queue::fake();

        $participant = $this->approvedParticipant();
        $this->issuedParticipantId = $participant->id;
        $admin = User::first();
        $this->actingAs($admin)->post("/admin/internship/participants/{$participant->id}/certificate", $this->certificatePayload());

        $this->actingAs($admin)->get('/admin/internship/participants')
            ->assertOk()
            ->assertInertia(function (AssertableInertia $page) {
                $page->component('Admin/Internship/Participants')->has('criteria');

                $row = collect($page->toArray()['props']['participants']['data'])
                    ->firstWhere('id', $this->issuedParticipantId);

                $this->assertNotNull($row, 'Participant row missing from payload.');
                $this->assertSame(InternshipCertificate::firstOrFail()->certificate_number, $row['certificate']['number']);
                $this->assertSame(0, $row['certificate']['sendCount']);
            });
    }

    public function test_admin_can_revoke_certificate(): void
    {
        Storage::fake('local');
        Queue::fake();

        $participant = $this->approvedParticipant();
        $admin = User::first();
        $this->actingAs($admin)->post("/admin/internship/participants/{$participant->id}/certificate", $this->certificatePayload());

        $this->actingAs($admin)
            ->delete("/admin/internship/participants/{$participant->id}/certificate")
            ->assertRedirect();

        $this->assertSame(0, InternshipCertificate::count());
        $this->assertSame(0, InternshipCertificateScore::count());
    }

    public function test_predicate_thresholds(): void
    {
        $this->assertSame('Sangat Baik', InternshipCertificate::predicateFor(90));
        $this->assertSame('Baik', InternshipCertificate::predicateFor(89.99));
        $this->assertSame('Cukup', InternshipCertificate::predicateFor(70));
        $this->assertSame('Kurang', InternshipCertificate::predicateFor(69.99));
    }

    public function test_certificate_numbers_are_sequential(): void
    {
        Storage::fake('local');
        Queue::fake();

        $service = app(InternshipCertificateService::class);
        $year = now()->year;

        $this->assertSame("SERT-MAG-{$year}-0001", $service->nextNumber());

        $participant = $this->approvedParticipant();
        $this->actingAs(User::first())->post("/admin/internship/participants/{$participant->id}/certificate", $this->certificatePayload());

        $this->assertSame("SERT-MAG-{$year}-0002", $service->nextNumber());
    }

    public function test_guests_cannot_manage_certificates(): void
    {
        $participant = $this->approvedParticipant();

        // Drop the admin session established while building the fixture.
        auth()->logout();

        $this->post("/admin/internship/participants/{$participant->id}/certificate", $this->certificatePayload())
            ->assertRedirect('/login');
        $this->post("/admin/internship/participants/{$participant->id}/certificate/send")
            ->assertRedirect('/login');
    }
}
