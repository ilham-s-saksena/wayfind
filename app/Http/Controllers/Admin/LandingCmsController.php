<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Landing\LandingGalleryItem;
use App\Models\Landing\LandingHeroSlide;
use App\Models\Landing\LandingLabel;
use App\Models\Landing\LandingNavigationItem;
use App\Models\Landing\LandingNewsItem;
use App\Models\Landing\LandingProfileFact;
use App\Models\Landing\LandingProgram;
use App\Models\Landing\LandingScheduleDay;
use App\Models\Landing\LandingScheduleItem;
use App\Models\Landing\LandingSection;
use App\Models\Landing\LandingSetting;
use App\Models\Landing\LandingSocialLink;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Renders the Landing Page CMS screens. Each screen composes a small
 * domain-specific Vue component; write actions live in dedicated controllers.
 */
class LandingCmsController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Landing/Index', [
            'summary' => [
                'settings' => [
                    'site_title' => LandingSetting::current()->site_title,
                    'logo_path' => LandingSetting::current()->logo_path,
                ],
                'counts' => [
                    'hero' => LandingHeroSlide::count(),
                    'news' => LandingNewsItem::count(),
                    'programs' => LandingProgram::count(),
                    'schedule' => LandingScheduleItem::count(),
                    'gallery' => LandingGalleryItem::count(),
                    'sections' => LandingSection::count(),
                ],
            ],
        ]);
    }

    public function hero(): Response
    {
        return Inertia::render('Admin/Landing/Hero', [
            'slides' => LandingHeroSlide::query()->with('actions')->orderBy('sort_order')->get(),
        ]);
    }

    public function news(): Response
    {
        return Inertia::render('Admin/Landing/News', [
            'items' => LandingNewsItem::query()->ordered()->get(),
            'section' => LandingSection::query()->where('key', 'news')->first(),
        ]);
    }

    public function programs(): Response
    {
        return Inertia::render('Admin/Landing/Programs', [
            'items' => LandingProgram::query()->ordered()->get(),
            'section' => LandingSection::query()->where('key', 'programs')->first(),
        ]);
    }

    public function schedule(): Response
    {
        return Inertia::render('Admin/Landing/Schedule', [
            'days' => LandingScheduleDay::query()->with('items')->orderBy('sort_order')->get(),
            'section' => LandingSection::query()->where('key', 'schedule')->first(),
        ]);
    }

    public function gallery(): Response
    {
        return Inertia::render('Admin/Landing/Gallery', [
            'items' => LandingGalleryItem::query()->ordered()->get(),
            'section' => LandingSection::query()->where('key', 'gallery')->first(),
        ]);
    }

    public function live(): Response
    {
        $section = LandingSection::query()->where('key', 'live')->first();

        return Inertia::render('Admin/Landing/Live', [
            'section' => $section,
            'meta' => $section?->meta ?? [],
        ]);
    }

    public function profile(): Response
    {
        $section = LandingSection::query()->where('key', 'profile')->first();

        return Inertia::render('Admin/Landing/Profile', [
            'section' => $section,
            'facts' => LandingProfileFact::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function settings(): Response
    {
        return Inertia::render('Admin/Landing/Settings', [
            'settings' => LandingSetting::current(),
            'navigation' => LandingNavigationItem::query()->orderBy('group')->orderBy('sort_order')->get(),
            'socialLinks' => LandingSocialLink::query()->orderBy('sort_order')->get(),
            'labels' => LandingLabel::query()->orderBy('sort_order')->get(),
        ]);
    }
}
