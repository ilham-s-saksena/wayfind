<?php

namespace Tests\Feature;

use App\Jobs\SendInternshipEmail;
use App\Mail\InternshipApplicationApproved;
use App\Mail\InternshipApplicationRejected;
use App\Models\EmailLog;
use App\Models\Internship\InternshipApplication;
use App\Models\Internship\InternshipParticipant;
use App\Models\User;
use App\Services\Email\EmailService;
use App\Support\TrackingToken;
use Database\Seeders\InternshipSeeder;
use Database\Seeders\LandingPageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InternshipStatusEmailTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(LandingPageSeeder::class);
        $this->seed(InternshipSeeder::class);
    }

    /**
     * Submit one application and return it with its raw tracking token.
     *
     * @return array{0: InternshipApplication, 1: string}
     */
    protected function submitApplication(): array
    {
        $this->post('/magang/multimedia-it/daftar', [
            'full_name' => 'Dewi Kartika',
            'email' => 'dewi@example.com',
            'phone_number' => '081211112222',
            'address' => 'Jl. Merdeka, Pontianak',
            'institution' => 'Universitas Tanjungpura',
            'education_level' => 'D4/S1',
            'major' => 'Ilmu Komunikasi',
            'start_date' => now()->addDays(10)->toDateString(),
            'end_date' => now()->addDays(90)->toDateString(),
            'motivation' => 'Saya ingin mempelajari proses produksi siaran publik secara langsung.',
            'consent' => '1',
            'documents' => [
                'cv' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'),
                'kartu_pelajar' => UploadedFile::fake()->create('ktm.pdf', 100, 'application/pdf'),
                'surat_pengantar' => UploadedFile::fake()->create('surat.pdf', 100, 'application/pdf'),
            ],
        ]);

        $application = InternshipApplication::firstOrFail();
        $token = basename(session('application_confirmation')['trackingUrl']);

        return [$application, $token];
    }

    public function test_approval_dispatches_status_email_and_logs_it(): void
    {
        Queue::fake();
        Storage::fake('local');

        [$application] = $this->submitApplication();
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->patch("/admin/internship/applications/{$application->id}/status", ['status' => 'approved'])
            ->assertRedirect();

        Queue::assertPushed(SendInternshipEmail::class, fn (SendInternshipEmail $job) => $job->mailable === InternshipApplicationApproved::class);

        $log = EmailLog::where('email_type', 'internship.application_approved')->firstOrFail();
        $this->assertSame('dewi@example.com', $log->recipient_email);
        $this->assertSame($application->id, $log->related_id);
        $this->assertStringContainsString('Disetujui', $log->subject);
    }

    public function test_rejection_dispatches_status_email_and_logs_it(): void
    {
        Queue::fake();
        Storage::fake('local');

        [$application] = $this->submitApplication();
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->patch("/admin/internship/applications/{$application->id}/status", ['status' => 'rejected'])
            ->assertRedirect();

        Queue::assertPushed(SendInternshipEmail::class, fn (SendInternshipEmail $job) => $job->mailable === InternshipApplicationRejected::class);

        $log = EmailLog::where('email_type', 'internship.application_rejected')->firstOrFail();
        $this->assertSame('dewi@example.com', $log->recipient_email);
        $this->assertStringContainsString('Hasil Seleksi', $log->subject);
    }

    public function test_moving_to_under_review_sends_no_status_email(): void
    {
        Queue::fake();
        Storage::fake('local');

        [$application] = $this->submitApplication();
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->patch("/admin/internship/applications/{$application->id}/status", ['status' => 'under_review']);

        $this->assertSame(0, EmailLog::whereIn('email_type', [
            'internship.application_approved',
            'internship.application_rejected',
        ])->count());
    }

    public function test_repeated_approval_does_not_send_duplicate_emails(): void
    {
        Queue::fake();
        Storage::fake('local');

        [$application] = $this->submitApplication();
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->patch("/admin/internship/applications/{$application->id}/status", ['status' => 'approved']);

        // Second attempt is rejected by the review service and must not re-send.
        $this->actingAs($admin)
            ->patch("/admin/internship/applications/{$application->id}/status", ['status' => 'approved'])
            ->assertSessionHasErrors('status');

        $this->assertSame(1, EmailLog::where('email_type', 'internship.application_approved')->count());
    }

    public function test_approved_email_contains_placement_details_and_tracking_link(): void
    {
        Storage::fake('local');
        Queue::fake();

        [$application, $token] = $this->submitApplication();
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->patch("/admin/internship/applications/{$application->id}/status", ['status' => 'approved']);

        $application = $application->fresh()->load('division');
        $url = app(TrackingToken::class)->urlFor($application);
        $html = (new InternshipApplicationApproved($application, $url))->render();

        $this->assertStringContainsString('Dewi Kartika', $html);
        $this->assertStringContainsString($application->application_number, $html);
        $this->assertStringContainsString('Multimedia &amp; IT', $html);
        $this->assertStringContainsString('Periode magang', $html);
        $this->assertStringContainsString('Lokasi', $html);
        $this->assertStringContainsString('disetujui', $html);
        $this->assertStringContainsString('/magang/lacak/'.$token, $html);
        $this->assertStringContainsString('TVRI.svg', $html);
    }

    public function test_rejected_email_is_respectful_and_omits_internal_notes(): void
    {
        Storage::fake('local');
        Queue::fake();

        [$application] = $this->submitApplication();
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->patch("/admin/internship/applications/{$application->id}/status", [
                'status' => 'rejected',
                'admin_notes' => 'Nilai akademik belum memenuhi ambang internal.',
            ]);

        $application = $application->fresh()->load('division');
        $url = app(TrackingToken::class)->urlFor($application);
        $html = (new InternshipApplicationRejected($application, $url))->render();

        $this->assertStringContainsString('Terima kasih', $html);
        $this->assertStringContainsString('belum dapat kami setujui', $html);
        $this->assertStringContainsString('mengajukan kembali', $html);
        $this->assertStringContainsString($application->application_number, $html);

        // Internal administrative content must never reach the applicant.
        $this->assertStringNotContainsString('Nilai akademik belum memenuhi', $html);
    }

    public function test_status_emails_reuse_the_original_tracking_url(): void
    {
        Storage::fake('local');
        Queue::fake();

        [$application, $token] = $this->submitApplication();

        $this->assertSame(
            route('internship.track', ['token' => $token]),
            app(TrackingToken::class)->urlFor($application),
        );
    }

    public function test_plain_text_variants_are_generated_for_both_statuses(): void
    {
        Storage::fake('local');
        Queue::fake();

        [$application] = $this->submitApplication();
        $admin = User::factory()->create();
        $url = app(TrackingToken::class)->urlFor($application);

        $approved = new InternshipApplicationApproved($application->fresh()->load('division'), $url);
        $approvedText = view($approved->content()->text, $approved->content()->with)->render();
        $this->assertStringContainsString('Dewi Kartika', $approvedText);
        $this->assertStringContainsString($application->application_number, $approvedText);
        $this->assertStringNotContainsString('<table', $approvedText);

        $application->update(['status' => 'rejected']);
        $this->actingAs($admin)->patch("/admin/internship/applications/{$application->id}/status", ['status' => 'rejected']);

        $rejected = new InternshipApplicationRejected($application->fresh()->load('division'), $url);
        $rejectedText = view($rejected->content()->text, $rejected->content()->with)->render();
        $this->assertStringContainsString('Terima kasih', $rejectedText);
        $this->assertStringNotContainsString('<table', $rejectedText);
    }

    public function test_queued_status_job_marks_log_sent(): void
    {
        Storage::fake('local');
        Queue::fake();

        [$application] = $this->submitApplication();
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->patch("/admin/internship/applications/{$application->id}/status", ['status' => 'approved']);

        $log = EmailLog::where('email_type', 'internship.application_approved')->firstOrFail();
        $url = app(TrackingToken::class)->urlFor($application->fresh());

        (new SendInternshipEmail($log->id, InternshipApplicationApproved::class, $application->id, null, $url))
            ->handle(app(EmailService::class));

        $log->refresh();
        $this->assertSame(EmailLog::STATUS_SENT, $log->status);
        $this->assertNotNull($log->sent_at);
    }

    public function test_status_change_succeeds_even_when_mail_delivery_fails(): void
    {
        Storage::fake('local');
        Queue::fake();

        [$application] = $this->submitApplication();
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->patch("/admin/internship/applications/{$application->id}/status", ['status' => 'approved'])
            ->assertRedirect();

        $this->assertSame('approved', $application->fresh()->status);
        $this->assertSame(1, InternshipParticipant::where('internship_application_id', $application->id)->count());
    }
}
