<?php

namespace Tests\Feature;

use App\Models\Internship\InternshipApplication;
use App\Models\Internship\InternshipDivision;
use App\Models\Internship\InternshipParticipant;
use App\Models\User;
use App\Support\InternshipAvailability;
use Database\Seeders\InternshipSeeder;
use Database\Seeders\LandingPageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class InternshipSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(LandingPageSeeder::class);
        $this->seed(InternshipSeeder::class);
    }

    protected function validPayload(array $overrides = []): array
    {
        return array_merge([
            'full_name' => 'Rina Ayu Lestari',
            'email' => 'rina@example.com',
            'phone_number' => '081234567890',
            'address' => 'Jl. Kapuas No. 10, Pontianak',
            'institution' => 'Universitas Tanjungpura',
            'education_level' => 'D4/S1',
            'major' => 'Ilmu Komunikasi',
            'start_date' => now()->addDays(7)->toDateString(),
            'end_date' => now()->addDays(90)->toDateString(),
            'motivation' => 'Saya ingin mempelajari proses produksi siaran publik secara langsung dan mengembangkan keterampilan jurnalistik.',
            'consent' => '1',
        ], $overrides);
    }

    protected function divisionWithSpace(string $slug = 'produksi-siaran'): InternshipDivision
    {
        $division = InternshipDivision::where('slug', $slug)->firstOrFail();
        $division->update(['quota' => 10]);

        return $division->fresh();
    }

    public function test_portal_receives_database_content_and_shared_chrome(): void
    {
        $this->get('/magang')
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Internship/Index')
                ->has('content.divisions.items', 6)
                ->has('content.navigation', 5)
                ->has('content.footer')
                ->where('content.totals.capacity', 25)
                ->where('content.totals.occupied', 18)
                ->where('content.divisions.items.0.name', 'Teknik & Transmisi')
            );
    }

    public function test_division_detail_uses_database_participants(): void
    {
        $this->get('/magang/teknik-transmisi')
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Internship/Show')
                ->where('division.slug', 'teknik-transmisi')
                ->where('division.occupied', 4)
                ->where('division.available', 0)
                ->where('division.availability', 'full')
            );
    }

    public function test_seeder_is_idempotent(): void
    {
        $before = [InternshipDivision::count(), InternshipParticipant::count()];

        $this->seed(InternshipSeeder::class);
        $this->seed(InternshipSeeder::class);

        $this->assertSame($before, [InternshipDivision::count(), InternshipParticipant::count()]);
    }

    public function test_closed_division_rejects_application(): void
    {
        $this->get('/magang/program-konten/daftar')->assertRedirect();
        $this->post('/magang/program-konten/daftar', $this->validPayload())->assertRedirect();
        $this->assertSame(0, InternshipApplication::count());
    }

    public function test_guest_can_submit_application_with_pending_status(): void
    {
        Storage::fake('local');
        $division = $this->divisionWithSpace();

        $response = $this->post("/magang/{$division->slug}/daftar", $this->validPayload([
            'documents' => [
                'cv' => UploadedFile::fake()->create('cv.pdf', 200, 'application/pdf'),
                'kartu_pelajar' => UploadedFile::fake()->create('ktm.pdf', 150, 'application/pdf'),
                'surat_pengantar' => UploadedFile::fake()->create('surat.pdf', 120, 'application/pdf'),
            ],
        ]));

        $response->assertRedirect('/magang/pendaftaran/berhasil');

        $application = InternshipApplication::firstOrFail();
        $this->assertSame('pending', $application->status);
        $this->assertMatchesRegularExpression('/^MAG-\d{4}-\d{4}$/', $application->application_number);
        $this->assertSame($division->id, $application->internship_division_id);
        $this->assertCount(3, $application->documents);
        $this->assertSame(18, InternshipParticipant::count());

        foreach ($application->documents as $document) {
            Storage::disk('local')->assertExists($document->file_path);
        }

        $this->get('/magang/pendaftaran/berhasil')->assertOk();
    }

    public function test_required_documents_are_enforced(): void
    {
        Storage::fake('local');
        $division = $this->divisionWithSpace();

        $this->post("/magang/{$division->slug}/daftar", $this->validPayload())
            ->assertSessionHasErrors('documents');

        $this->assertSame(0, InternshipApplication::count());
    }

    public function test_document_mime_type_is_validated(): void
    {
        Storage::fake('local');
        $division = $this->divisionWithSpace();

        $this->post("/magang/{$division->slug}/daftar", $this->validPayload([
            'documents' => [
                'cv' => UploadedFile::fake()->create('cv.exe', 20, 'application/x-msdownload'),
                'kartu_pelajar' => UploadedFile::fake()->create('ktm.pdf', 150, 'application/pdf'),
                'surat_pengantar' => UploadedFile::fake()->create('surat.pdf', 120, 'application/pdf'),
            ],
        ]))->assertSessionHasErrors('documents.cv');

        $this->assertSame(0, InternshipApplication::count());
    }

    public function test_duplicate_active_application_is_rejected(): void
    {
        Storage::fake('local');
        $division = $this->divisionWithSpace();
        $payload = $this->validPayload([
            'documents' => [
                'cv' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'),
                'kartu_pelajar' => UploadedFile::fake()->create('ktm.pdf', 100, 'application/pdf'),
                'surat_pengantar' => UploadedFile::fake()->create('surat.pdf', 100, 'application/pdf'),
            ],
        ]);

        $this->post("/magang/{$division->slug}/daftar", $payload)->assertRedirect();
        $this->post("/magang/{$division->slug}/daftar", $payload)->assertSessionHasErrors('email');

        $this->assertSame(1, InternshipApplication::count());
    }

    public function test_guests_cannot_access_admin_or_documents(): void
    {
        $this->get('/admin/internship')->assertRedirect('/login');
        $this->get('/admin/internship/applications')->assertRedirect('/login');
        $this->patch('/admin/internship/applications/1/status', ['status' => 'approved'])->assertRedirect('/login');
        $this->get('/admin/internship/documents/1')->assertRedirect('/login');
    }

    public function test_approval_creates_participant_and_consumes_quota(): void
    {
        Storage::fake('local');
        $division = $this->divisionWithSpace();
        $before = InternshipParticipant::where('internship_division_id', $division->id)->occupying()->count();

        $this->post("/magang/{$division->slug}/daftar", $this->validPayload([
            'documents' => [
                'cv' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'),
                'kartu_pelajar' => UploadedFile::fake()->create('ktm.pdf', 100, 'application/pdf'),
                'surat_pengantar' => UploadedFile::fake()->create('surat.pdf', 100, 'application/pdf'),
            ],
        ]));

        $application = InternshipApplication::firstOrFail();
        $user = User::factory()->create();

        $this->actingAs($user)->patch("/admin/internship/applications/{$application->id}/status", [
            'status' => 'approved',
            'admin_notes' => 'Dokumen lengkap.',
        ])->assertRedirect();

        $application->refresh();
        $this->assertSame('approved', $application->status);
        $this->assertSame($user->id, $application->reviewed_by);
        $this->assertNotNull($application->reviewed_at);

        $participant = InternshipParticipant::where('internship_application_id', $application->id)->firstOrFail();
        $this->assertSame($division->id, $participant->internship_division_id);
        $this->assertSame('Rina L.', $participant->display_name);

        $this->assertSame($before + 1, InternshipParticipant::where('internship_division_id', $division->id)->occupying()->count());

        // Re-approving must not create a second participant.
        $this->actingAs($user)->patch("/admin/internship/applications/{$application->id}/status", ['status' => 'approved'])
            ->assertSessionHasErrors('status');

        $this->assertSame(1, InternshipParticipant::where('internship_application_id', $application->id)->count());
    }

    public function test_approval_is_blocked_when_quota_is_full_at_review_time(): void
    {
        Storage::fake('local');
        $division = $this->divisionWithSpace();

        // Submit while capacity still exists, then fill the quota before review.
        $this->post("/magang/{$division->slug}/daftar", $this->validPayload([
            'documents' => [
                'cv' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'),
                'kartu_pelajar' => UploadedFile::fake()->create('ktm.pdf', 100, 'application/pdf'),
                'surat_pengantar' => UploadedFile::fake()->create('surat.pdf', 100, 'application/pdf'),
            ],
        ]));

        $application = InternshipApplication::firstOrFail();
        $division->update(['quota' => InternshipParticipant::where('internship_division_id', $division->id)->occupying()->count()]);
        $user = User::factory()->create();

        $this->actingAs($user)->patch("/admin/internship/applications/{$application->id}/status", ['status' => 'approved'])
            ->assertSessionHasErrors('status');

        $this->assertSame('pending', $application->fresh()->status);
        $this->assertSame(0, InternshipParticipant::where('internship_application_id', $application->id)->count());
    }

    public function test_application_page_reports_true_availability(): void
    {
        Storage::fake('local');
        $division = $this->divisionWithSpace();

        $this->post("/magang/{$division->slug}/daftar", $this->validPayload([
            'documents' => [
                'cv' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'),
                'kartu_pelajar' => UploadedFile::fake()->create('ktm.pdf', 100, 'application/pdf'),
                'surat_pengantar' => UploadedFile::fake()->create('surat.pdf', 100, 'application/pdf'),
            ],
        ]));

        $application = InternshipApplication::firstOrFail();
        $user = User::factory()->create();

        $expected = app(InternshipAvailability::class)->available($division);

        $this->actingAs($user)
            ->get("/admin/internship/applications/{$application->id}")
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->where('capacity.quota', $division->quota)
                ->where('capacity.available', $expected)
                ->where('capacity.occupied', $division->quota - $expected)
            );

        $this->assertGreaterThan(0, $expected, 'Test requires at least one free slot.');
    }

    public function test_full_division_still_accepts_application(): void
    {
        Storage::fake('local');
        $division = InternshipDivision::where('slug', 'teknik-transmisi')->firstOrFail();

        // Fill the division to capacity.
        $division->update(['quota' => InternshipParticipant::where('internship_division_id', $division->id)->occupying()->count()]);
        $this->assertSame(0, app(InternshipAvailability::class)->available($division));

        // The form page remains reachable and advertises the full state.
        $this->get("/magang/{$division->slug}/daftar")
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Internship/Apply')
                ->where('division.availability', 'full')
                ->where('division.available', 0)
            );

        // Submission is not blocked by quota, so applicants can plan ahead.
        $this->post("/magang/{$division->slug}/daftar", $this->validPayload([
            'documents' => [
                'cv' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'),
                'kartu_pelajar' => UploadedFile::fake()->create('ktm.pdf', 100, 'application/pdf'),
                'surat_pengantar' => UploadedFile::fake()->create('surat.pdf', 100, 'application/pdf'),
            ],
        ]))->assertRedirect('/magang/pendaftaran/berhasil');

        $application = InternshipApplication::firstOrFail();
        $this->assertSame('pending', $application->status);
        $this->assertSame($division->id, $application->internship_division_id);
    }

    public function test_rejection_does_not_create_participant_or_consume_quota(): void
    {
        Storage::fake('local');
        $division = $this->divisionWithSpace();
        $before = InternshipParticipant::count();

        $this->post("/magang/{$division->slug}/daftar", $this->validPayload([
            'documents' => [
                'cv' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'),
                'kartu_pelajar' => UploadedFile::fake()->create('ktm.pdf', 100, 'application/pdf'),
                'surat_pengantar' => UploadedFile::fake()->create('surat.pdf', 100, 'application/pdf'),
            ],
        ]));

        $application = InternshipApplication::firstOrFail();
        $user = User::factory()->create();

        $this->actingAs($user)->patch("/admin/internship/applications/{$application->id}/status", [
            'status' => 'rejected',
            'admin_notes' => 'Berkas tidak sesuai.',
        ])->assertRedirect();

        $this->assertSame('rejected', $application->fresh()->status);
        $this->assertSame($before, InternshipParticipant::count());
    }

    public function test_reversing_approval_removes_participant(): void
    {
        Storage::fake('local');
        $division = $this->divisionWithSpace();

        $this->post("/magang/{$division->slug}/daftar", $this->validPayload([
            'documents' => [
                'cv' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'),
                'kartu_pelajar' => UploadedFile::fake()->create('ktm.pdf', 100, 'application/pdf'),
                'surat_pengantar' => UploadedFile::fake()->create('surat.pdf', 100, 'application/pdf'),
            ],
        ]));

        $application = InternshipApplication::firstOrFail();
        $user = User::factory()->create();

        $this->actingAs($user)->patch("/admin/internship/applications/{$application->id}/status", ['status' => 'approved']);
        $this->assertSame(1, InternshipParticipant::where('internship_application_id', $application->id)->count());

        $this->actingAs($user)->patch("/admin/internship/applications/{$application->id}/status", ['status' => 'rejected']);
        $this->assertSame(0, InternshipParticipant::where('internship_application_id', $application->id)->count());
    }

    public function test_admin_can_review_filters_and_documents_securely(): void
    {
        Storage::fake('local');
        $division = $this->divisionWithSpace();

        $this->post("/magang/{$division->slug}/daftar", $this->validPayload([
            'documents' => [
                'cv' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'),
                'kartu_pelajar' => UploadedFile::fake()->create('ktm.pdf', 100, 'application/pdf'),
                'surat_pengantar' => UploadedFile::fake()->create('surat.pdf', 100, 'application/pdf'),
            ],
        ]));

        $application = InternshipApplication::firstOrFail();
        $document = $application->documents()->firstOrFail();
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin/internship/applications')
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Admin/Internship/Applications')
                ->has('applications.data', 1)
                ->where('applications.data.0.number', $application->application_number)
            );

        $this->actingAs($user)->get('/admin/internship/applications?status=approved')
            ->assertInertia(fn (AssertableInertia $page) => $page->has('applications.data', 0));

        $this->actingAs($user)->get("/admin/internship/applications/{$application->id}")
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Admin/Internship/Application')
                ->has('documents', 3)
                ->where('application.fullName', 'Rina Ayu Lestari')
            );

        $this->actingAs($user)->get("/admin/internship/documents/{$document->id}")->assertOk();
        $this->actingAs($user)->get("/admin/internship/documents/{$document->id}/preview")->assertOk();
    }

    public function test_participant_management_and_quota_guard(): void
    {
        $user = User::factory()->create();
        $division = InternshipDivision::where('slug', 'teknik-transmisi')->firstOrFail();

        $this->actingAs($user)->get('/admin/internship/divisions')
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Admin/Internship/Divisions')
                ->has('divisions', 6)
            );

        // Quota cannot be reduced below current occupancy.
        $this->actingAs($user)->put("/admin/internship/divisions/{$division->id}", [
            'name' => $division->name,
            'category' => $division->category,
            'summary' => $division->summary,
            'description' => $division->description,
            'quota' => 1,
            'is_accepting' => true,
            'is_active' => true,
        ])->assertSessionHasErrors('quota');

        $this->actingAs($user)->put("/admin/internship/divisions/{$division->id}", [
            'name' => $division->name,
            'category' => $division->category,
            'summary' => $division->summary,
            'description' => $division->description,
            'quota' => 8,
            'is_accepting' => true,
            'is_active' => true,
        ])->assertRedirect();

        $this->assertSame(8, $division->fresh()->quota);

        $participant = InternshipParticipant::where('internship_division_id', $division->id)->firstOrFail();

        $this->actingAs($user)->put("/admin/internship/participants/{$participant->id}", [
            'display_name' => $participant->display_name,
            'institution' => $participant->institution,
            'start_date' => $participant->start_date->toDateString(),
            'end_date' => $participant->end_date->addDays(10)->toDateString(),
            'status' => 'active',
        ])->assertRedirect();

        $this->assertTrue($participant->fresh()->end_date->greaterThan($participant->start_date));
    }

    public function test_participants_are_hidden_when_division_inactive(): void
    {
        $division = InternshipDivision::where('slug', 'multimedia-it')->firstOrFail();
        $division->update(['is_active' => false]);

        $this->get('/magang')->assertInertia(fn (AssertableInertia $page) => $page
            ->has('content.divisions.items', 5)
        );

        $this->get('/magang/multimedia-it')->assertInertia(fn (AssertableInertia $page) => $page
            ->where('division', null)
        );
    }
}
