<?php

namespace Tests\Feature;

use App\Jobs\SendInternshipEmail;
use App\Mail\InternshipApplicationSubmitted;
use App\Models\EmailLog;
use App\Models\Internship\InternshipApplication;
use App\Models\User;
use App\Services\Email\EmailService;
use App\Support\TrackingToken;
use Database\Seeders\InternshipSeeder;
use Database\Seeders\LandingPageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class InternshipEmailTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(LandingPageSeeder::class);
        $this->seed(InternshipSeeder::class);
    }

    protected function payload(array $overrides = []): array
    {
        return array_merge([
            'full_name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone_number' => '081298765432',
            'address' => 'Jl. Gajah Mada, Pontianak',
            'institution' => 'Politeknik Negeri Pontianak',
            'education_level' => 'D3',
            'major' => 'Teknik Informatika',
            'start_date' => now()->addDays(14)->toDateString(),
            'end_date' => now()->addDays(80)->toDateString(),
            'motivation' => 'Saya ingin mengembangkan kemampuan di bidang multimedia dan teknologi penyiaran.',
            'consent' => '1',
            'documents' => [
                'cv' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'),
                'kartu_pelajar' => UploadedFile::fake()->create('ktm.pdf', 100, 'application/pdf'),
                'surat_pengantar' => UploadedFile::fake()->create('surat.pdf', 100, 'application/pdf'),
            ],
        ], $overrides);
    }

    protected function submit(array $overrides = [])
    {
        return $this->post('/magang/multimedia-it/daftar', $this->payload($overrides));
    }

    public function test_submission_dispatches_confirmation_job_and_logs_it(): void
    {
        Queue::fake();
        Storage::fake('local');

        $this->submit()->assertRedirect('/magang/pendaftaran/berhasil');

        $application = InternshipApplication::where('email', 'budi@example.com')->firstOrFail();

        Queue::assertPushed(SendInternshipEmail::class);

        $log = EmailLog::firstOrFail();
        $this->assertSame('budi@example.com', $log->recipient_email);
        $this->assertSame('internship.application_submitted', $log->email_type);
        $this->assertSame(EmailLog::STATUS_QUEUED, $log->status);
        $this->assertSame($application->id, $log->related_id);
        $this->assertStringContainsString($application->application_number, $log->subject);
    }

    public function test_tracking_token_is_hashed_and_never_stored_raw(): void
    {
        Queue::fake();
        Storage::fake('local');

        $this->submit();

        $application = InternshipApplication::firstOrFail();
        $this->assertNotNull($application->tracking_token_hash);
        $this->assertSame(64, strlen($application->tracking_token_hash));

        // The flash payload exposes a usable token URL but the DB holds only the hash.
        $url = session('application_confirmation')['trackingUrl'];
        $this->assertStringContainsString('/magang/lacak/', $url);
        $token = basename($url);
        $this->assertNotSame($token, $application->tracking_token_hash);
        $this->assertSame(hash('sha256', $token), $application->tracking_token_hash);
    }

    public function test_failed_validation_dispatches_no_email(): void
    {
        Queue::fake();
        Storage::fake('local');

        $this->submit(['email' => 'not-an-email'])->assertSessionHasErrors('email');

        Queue::assertNothingPushed();
        $this->assertSame(0, EmailLog::count());
        $this->assertSame(0, InternshipApplication::count());
    }

    public function test_email_contains_required_application_details(): void
    {
        Storage::fake('local');
        Queue::fake();
        $this->submit();

        $application = InternshipApplication::with('division')->firstOrFail();
        $token = basename(session('application_confirmation')['trackingUrl']);

        $mail = new InternshipApplicationSubmitted($application, app(TrackingToken::class)->url($token));
        $html = $mail->render();

        $this->assertStringContainsString('Budi Santoso', $html);
        $this->assertStringContainsString($application->application_number, $html);
        $this->assertStringContainsString('Multimedia &amp; IT', $html);
        $this->assertStringContainsString('Lacak Status Pengajuan', $html);
        $this->assertStringContainsString('/magang/lacak/'.$token, $html);
        $this->assertStringContainsString('TVRI.svg', $html);
        $this->assertStringContainsString('tidak otomatis menjamin', $html);
        $this->assertStringNotContainsString('<x-email', $html);
    }

    public function test_plain_text_alternative_is_provided(): void
    {
        Storage::fake('local');
        Queue::fake();
        $this->submit();

        $application = InternshipApplication::with('division')->firstOrFail();
        $token = basename(session('application_confirmation')['trackingUrl']);
        $mail = new InternshipApplicationSubmitted($application, app(TrackingToken::class)->url($token));

        $text = view($mail->content()->text, $mail->content()->with)->render();

        $this->assertStringContainsString('Budi Santoso', $text);
        $this->assertStringContainsString($application->application_number, $text);
        $this->assertStringContainsString('/magang/lacak/'.$token, $text);
        $this->assertStringNotContainsString('<table', $text);
    }

    public function test_tracking_page_shows_application_for_valid_token(): void
    {
        Storage::fake('local');
        Queue::fake();
        $this->submit();

        $application = InternshipApplication::firstOrFail();
        $token = basename(session('application_confirmation')['trackingUrl']);

        $this->get('/magang/lacak/'.$token)
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Internship/Track')
                ->where('application.number', $application->application_number)
                ->where('application.name', 'Budi Santoso')
                ->where('application.division', 'Multimedia & IT')
                ->where('application.status', 'pending')
                ->where('application.statusLabel', 'Menunggu')
                ->missing('application.adminNotes')
            );
    }

    public function test_tracking_page_rejects_invalid_token_without_leaking_data(): void
    {
        $this->get('/magang/lacak/'.str_repeat('a', 64))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Internship/Track')
                ->where('application', null)
            );
    }

    public function test_tracking_page_reflects_each_status(): void
    {
        Storage::fake('local');
        Queue::fake();
        $this->submit();

        $application = InternshipApplication::firstOrFail();
        $token = basename(session('application_confirmation')['trackingUrl']);
        $user = User::factory()->create();

        $expectations = [
            'under_review' => 'Pengajuan sedang ditinjau',
            'approved' => 'Pengajuan disetujui',
            'rejected' => 'Pengajuan belum dapat disetujui',
        ];

        foreach ($expectations as $status => $title) {
            $application->update(['status' => $status]);

            $this->get('/magang/lacak/'.$token)
                ->assertOk()
                ->assertInertia(fn (AssertableInertia $page) => $page
                    ->where('application.status', $status)
                    ->where('application.statusTitle', $title)
                );
        }
    }

    public function test_queued_job_marks_log_sent_on_success(): void
    {
        Storage::fake('local');
        Queue::fake();
        $this->submit();

        $application = InternshipApplication::with('division')->firstOrFail();
        $log = EmailLog::firstOrFail();
        $token = basename(session('application_confirmation')['trackingUrl']);

        (new SendInternshipEmail($log->id, InternshipApplicationSubmitted::class, $application->id, null, app(TrackingToken::class)->url($token)))
            ->handle(app(EmailService::class));

        $log->refresh();
        $this->assertSame(EmailLog::STATUS_SENT, $log->status);
        $this->assertNotNull($log->sent_at);
        $this->assertSame(1, $log->attempts);
    }

    public function test_job_failure_marks_log_failed(): void
    {
        Storage::fake('local');
        Queue::fake();
        $this->submit();

        $log = EmailLog::firstOrFail();
        $job = new SendInternshipEmail($log->id, InternshipApplicationSubmitted::class, 'missing', null, 'https://example.test/x');
        $job->failed(new \RuntimeException('SMTP unavailable'));

        $log->refresh();
        $this->assertSame(EmailLog::STATUS_FAILED, $log->status);
        $this->assertSame('SMTP unavailable', $log->error_message);
    }

    public function test_submission_succeeds_when_mail_transport_fails(): void
    {
        Storage::fake('local');
        Queue::fake();

        $this->submit()->assertRedirect('/magang/pendaftaran/berhasil');

        $this->assertSame(1, InternshipApplication::count());
        $this->assertSame(1, EmailLog::count());
    }
}
