<?php

namespace Tests\Feature;

use App\Models\Landing\LandingGalleryItem;
use App\Models\Landing\LandingHeroSlide;
use App\Models\Landing\LandingNewsItem;
use App\Models\Landing\LandingProgram;
use App\Models\Landing\LandingScheduleDay;
use App\Models\Landing\LandingSection;
use App\Models\User;
use Database\Seeders\LandingPageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class LandingCmsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(LandingPageSeeder::class);
    }

    public function test_public_page_receives_database_content(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Landing/Index')
                ->where('content.title', 'TVRI Kalimantan Barat')
                ->has('content.navigation', 5)
                ->has('content.utilityLinks', 3)
                ->has('content.socialLinks', 4)
                ->has('content.heroSlides', 1)
                ->has('content.news.items', 3)
                ->has('content.programs.items', 3)
                ->has('content.schedule.days', 3)
                ->has('content.gallery.items', 5)
                ->has('content.profile.facts', 3)
            );
    }

    public function test_seeder_is_idempotent(): void
    {
        $before = [
            LandingNewsItem::count(),
            LandingProgram::count(),
            LandingGalleryItem::count(),
            LandingScheduleDay::count(),
        ];

        $this->seed(LandingPageSeeder::class);
        $this->seed(LandingPageSeeder::class);

        $this->assertSame($before, [
            LandingNewsItem::count(),
            LandingProgram::count(),
            LandingGalleryItem::count(),
            LandingScheduleDay::count(),
        ]);
    }

    public function test_guest_cannot_access_cms(): void
    {
        $this->get('/admin/landing')->assertRedirect('/login');
        $this->post('/admin/landing/news', [])->assertRedirect('/login');
        $this->delete('/admin/landing/news/1')->assertRedirect('/login');
    }

    public function test_admin_can_create_update_and_delete_news(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/admin/landing/news', [
            'title' => 'Berita Uji Coba CMS',
            'category' => 'Daerah',
            'excerpt' => 'Ringkasan uji coba.',
            'published_at' => '2026-11-28',
            'url' => '#berita',
            'is_lead' => false,
            'is_active' => true,
        ])->assertRedirect();

        $news = LandingNewsItem::where('title', 'Berita Uji Coba CMS')->firstOrFail();

        $this->actingAs($user)->put("/admin/landing/news/{$news->id}", [
            'title' => 'Berita Uji Coba Diperbarui',
            'category' => 'Daerah',
            'is_lead' => false,
            'is_active' => true,
        ])->assertRedirect();

        $this->assertDatabaseHas('landing_news_items', ['id' => $news->id, 'title' => 'Berita Uji Coba Diperbarui']);

        $this->actingAs($user)->delete("/admin/landing/news/{$news->id}")->assertRedirect();

        $this->assertDatabaseMissing('landing_news_items', ['id' => $news->id]);
    }

    public function test_inactive_content_is_hidden_from_public_page(): void
    {
        LandingNewsItem::query()->where('is_lead', false)->update(['is_active' => false]);
        LandingProgram::query()->update(['is_active' => false]);
        LandingGalleryItem::query()->update(['is_active' => false]);

        $this->get('/')->assertInertia(fn (AssertableInertia $page) => $page
            ->has('content.news.items', 0)
            ->has('content.programs.items', 0)
            ->has('content.gallery.items', 0)
        );
    }

    public function test_news_reordering_persists(): void
    {
        $user = User::factory()->create();
        $ids = LandingNewsItem::query()->ordered()->pluck('id')->reverse()->values()->all();

        $this->actingAs($user)
            ->post('/admin/landing/news/reorder', ['ids' => $ids])
            ->assertRedirect();

        $this->assertSame($ids, LandingNewsItem::query()->ordered()->pluck('id')->all());
    }

    public function test_only_one_news_item_can_be_lead(): void
    {
        $user = User::factory()->create();
        $item = LandingNewsItem::query()->where('is_lead', false)->firstOrFail();

        $this->actingAs($user)->put("/admin/landing/news/{$item->id}", [
            'title' => $item->title,
            'category' => $item->category,
            'is_lead' => true,
            'is_active' => true,
        ])->assertRedirect();

        $this->assertSame(1, LandingNewsItem::where('is_lead', true)->count());
        $this->assertTrue($item->fresh()->is_lead);
    }

    public function test_admin_can_update_section_and_hero(): void
    {
        $user = User::factory()->create();
        $section = LandingSection::where('key', 'news')->firstOrFail();
        $slide = LandingHeroSlide::firstOrFail();

        $this->actingAs($user)->put("/admin/landing/sections/{$section->id}", [
            'title' => 'Kabar Terkini',
            'more_label' => 'Semua Kabar',
            'more_href' => '#berita',
            'is_active' => true,
        ])->assertRedirect();

        $this->actingAs($user)->put("/admin/landing/hero/{$slide->id}", [
            'title' => 'Judul Hero Baru',
            'description' => 'Deskripsi baru.',
            'is_active' => true,
            'actions' => [
                ['label' => 'Peta', 'url' => '/map', 'variant' => 'primary', 'icon' => 'map'],
            ],
        ])->assertRedirect();

        $this->get('/')->assertInertia(fn (AssertableInertia $page) => $page
            ->where('content.news.title', 'Kabar Terkini')
            ->where('content.heroSlides.0.title', 'Judul Hero Baru')
            ->has('content.heroSlides.0.actions', 1)
        );
    }

    public function test_admin_can_manage_schedule_items(): void
    {
        $user = User::factory()->create();
        $day = LandingScheduleDay::where('key', 'hari-ini')->firstOrFail();

        $this->actingAs($user)->post("/admin/landing/schedule/days/{$day->id}/items", [
            'time' => '20:00',
            'title' => 'Acara Malam',
        ])->assertRedirect();

        $this->assertDatabaseHas('landing_schedule_items', ['landing_schedule_day_id' => $day->id, 'time' => '20:00', 'title' => 'Acara Malam']);
    }
}
