<?php

namespace Tests\Feature;

use App\Models\Internship\InternshipDivision;
use App\Models\Landing\LandingNewsItem;
use App\Models\Landing\LandingProgram;
use App\Models\User;
use Database\Seeders\InternshipSeeder;
use Database\Seeders\LandingPageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(LandingPageSeeder::class);
        $this->seed(InternshipSeeder::class);
    }

    public function test_dashboard_data_comes_from_the_database(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Dashboard')
                ->has('summary.stats', 4)
                ->where('summary.stats.0.id', 'news')
                ->where('summary.stats.0.value', LandingNewsItem::count())
                ->where('summary.stats.1.value', LandingProgram::count())
                ->has('summary.activity', 4)
                ->has('summary.latestNews', 4)
                ->has('summary.schedule.items', 4)
                ->where('summary.schedule.day', 'Hari Ini')
                ->has('internship.totals')
                ->where('internship.totals.divisions', 6)
                ->where('internship.totals.capacity', 25)
                ->where('internship.totals.occupied', 18)
                ->where('internship.totals.available', 5)
                ->has('internship.items', 6)
                ->where('internship.items.0.name', 'Teknik & Transmisi')
                ->where('internship.items.0.status', 'full')
            );
    }

    public function test_dashboard_counts_follow_database_changes(): void
    {
        $user = User::factory()->create();

        InternshipDivision::where('slug', 'multimedia-it')->update(['quota' => 10]);
        LandingNewsItem::query()->update(['is_active' => false]);
        LandingProgram::query()->limit(1)->update(['is_active' => false]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->where('internship.totals.capacity', 31)
                ->where('internship.totals.available', 11)
                ->where('summary.stats.0.value', 0)
                ->where('summary.stats.1.value', LandingProgram::where('is_active', true)->count())
                ->has('summary.latestNews', 0)
            );
    }

    public function test_dashboard_handles_empty_content(): void
    {
        $user = User::factory()->create();

        LandingNewsItem::query()->delete();
        LandingProgram::query()->delete();
        InternshipDivision::query()->update(['is_active' => false]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->where('summary.stats.0.value', 0)
                ->has('summary.latestNews', 0)
                ->has('internship.items', 0)
            );
    }

    public function test_guests_cannot_view_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }
}
