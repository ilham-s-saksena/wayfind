<?php

namespace App\Support;

use App\Models\Landing\LandingGalleryItem;
use App\Models\Landing\LandingHeroSlide;
use App\Models\Landing\LandingLabel;
use App\Models\Landing\LandingNavigationItem;
use App\Models\Landing\LandingNewsItem;
use App\Models\Landing\LandingProfileFact;
use App\Models\Landing\LandingProgram;
use App\Models\Landing\LandingScheduleDay;
use App\Models\Landing\LandingSection;
use App\Models\Landing\LandingSetting;
use App\Models\Landing\LandingSocialLink;

/**
 * Builds the Landing Page payload expected by the public Vue components.
 * Mirrors the former resources/js/data/landingPage.js shape so the
 * presentation layer keeps working unchanged.
 */
class LandingContent
{
    public function build(): array
    {
        $settings = LandingSetting::current();
        $sections = LandingSection::query()->where('is_active', true)->get()->keyBy('key');
        $labels = LandingLabel::query()->orderBy('sort_order')->pluck('label', 'key');

        $heroSlides = LandingHeroSlide::query()
            ->active()
            ->with('actions')
            ->orderBy('sort_order')
            ->get();

        $news = LandingNewsItem::query()
            ->active()
            ->ordered()
            ->get();

        $newsSection = $sections->get('news');
        $liveSection = $sections->get('live');
        $programSection = $sections->get('programs');
        $scheduleSection = $sections->get('schedule');
        $profileSection = $sections->get('profile');
        $gallerySection = $sections->get('gallery');
        $internshipSection = $sections->get('internship');

        $liveMeta = $liveSection?->meta ?? [];

        return [
            'title' => $settings->site_title,
            'logo' => $settings->logo_path,
            'fallbackImage' => $settings->fallback_image_path,
            'labels' => $labels->all(),
            'navigation' => $this->navigation('main'),
            'utilityLinks' => $this->navigation('utility'),
            'socialLinks' => LandingSocialLink::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get()
                ->map(fn (LandingSocialLink $link): array => [
                    'platform' => $link->platform,
                    'label' => $link->label,
                    'href' => $link->url,
                ])->all(),
            'heroSlides' => $heroSlides->map(fn (LandingHeroSlide $slide): array => [
                'id' => $slide->key,
                'eyebrow' => $slide->eyebrow,
                'title' => $slide->title,
                'description' => $slide->description,
                'image' => $slide->image_path,
                'imageAlt' => $slide->image_alt,
                'count' => $heroSlides->count(),
                'actions' => $slide->actions->map(fn ($action): array => [
                    'label' => $action->label,
                    'href' => $action->url,
                    'variant' => $action->variant,
                    'icon' => $action->icon,
                ])->all(),
            ])->values()->all(),
            'news' => [
                'title' => $newsSection?->title,
                'moreLabel' => $newsSection?->more_label,
                'moreHref' => $newsSection?->more_href,
                'lead' => $this->newsItem($news->firstWhere('is_lead', true)),
                'items' => $news
                    ->where('is_lead', false)
                    ->map(fn (LandingNewsItem $item): array => $this->newsItem($item))
                    ->values()
                    ->all(),
            ],
            'live' => [
                'title' => $liveSection?->title,
                'status' => $liveMeta['status'] ?? null,
                'description' => $liveSection?->description,
                'image' => $liveMeta['image_path'] ?? null,
                'imageAlt' => $liveMeta['image_alt'] ?? null,
                'streamUrl' => $liveMeta['stream_url'] ?? null,
                'actionLabel' => $liveMeta['action_label'] ?? null,
                'availabilityNote' => $liveMeta['availability_note'] ?? null,
            ],
            'programs' => [
                'title' => $programSection?->title,
                'moreLabel' => $programSection?->more_label,
                'moreHref' => $programSection?->more_href,
                'emptyTitle' => $programSection?->empty_title,
                'emptyMessage' => $programSection?->empty_message,
                'items' => LandingProgram::query()
                    ->active()
                    ->ordered()
                    ->get()
                    ->map(fn (LandingProgram $program): array => [
                        'id' => $program->key,
                        'image' => $program->image_path,
                        'fallbackImage' => $program->fallback_image_path,
                        'imageAlt' => $program->image_alt,
                        'title' => $program->title,
                        'category' => $program->category,
                        'description' => $program->description,
                    ])->all(),
            ],
            'schedule' => [
                'title' => $scheduleSection?->title,
                'moreLabel' => $scheduleSection?->more_label,
                'moreHref' => $scheduleSection?->more_href,
                'timezone' => $scheduleSection?->meta['timezone'] ?? null,
                'note' => $scheduleSection?->meta['note'] ?? null,
                'emptyMessage' => $scheduleSection?->empty_message,
                'days' => LandingScheduleDay::query()
                    ->active()
                    ->with('items')
                    ->orderBy('sort_order')
                    ->get()
                    ->map(fn (LandingScheduleDay $day): array => [
                        'id' => $day->key,
                        'label' => $day->label,
                        'items' => $day->items->map(fn ($item): array => [
                            'id' => $item->id,
                            'time' => $item->time,
                            'title' => $item->title,
                        ])->all(),
                    ])->all(),
            ],
            'profile' => [
                'title' => $profileSection?->title,
                'description' => $profileSection?->description,
                'image' => $profileSection?->meta['image_path'] ?? null,
                'imageAlt' => $profileSection?->meta['image_alt'] ?? null,
                'moreLabel' => $profileSection?->more_label,
                'moreHref' => $profileSection?->more_href,
                'facts' => LandingProfileFact::query()
                    ->orderBy('sort_order')
                    ->get()
                    ->map(fn (LandingProfileFact $fact): array => [
                        'label' => $fact->label,
                        'value' => $fact->value,
                    ])->all(),
            ],
            'gallery' => [
                'title' => $gallerySection?->title,
                'moreLabel' => $gallerySection?->more_label,
                'moreHref' => $gallerySection?->more_href,
                'items' => LandingGalleryItem::query()
                    ->active()
                    ->ordered()
                    ->get()
                    ->map(fn (LandingGalleryItem $item): array => [
                        'id' => $item->key,
                        'image' => $item->image_path,
                        'fallbackImage' => $item->fallback_image_path,
                        'alt' => $item->alt,
                        'caption' => $item->caption,
                    ])->all(),
            ],
            'internship' => [
                'title' => $internshipSection?->title,
                'description' => $internshipSection?->description,
                'status' => $internshipSection?->more_label,
            ],
            'footer' => [
                'statement' => $settings->footer_statement,
                'serviceDescription' => $settings->footer_service_description,
                'copyrightName' => $settings->footer_copyright_name,
                'informationLabel' => $settings->footer_information_label,
                'contactHref' => $settings->footer_contact_href,
                'privacyHref' => $settings->footer_privacy_href,
                'sitemapHref' => $settings->footer_sitemap_href,
            ],
        ];
    }

    protected function navigation(string $group): array
    {
        return LandingNavigationItem::query()
            ->forGroup($group)
            ->orderBy('sort_order')
            ->get()
            ->map(fn (LandingNavigationItem $item): array => [
                'label' => $item->label,
                'href' => $item->url,
            ])->all();
    }

    protected function newsItem(?LandingNewsItem $item): ?array
    {
        if (! $item) {
            return null;
        }

        return [
            'id' => $item->key,
            'image' => $item->image_path,
            'fallbackImage' => $item->fallback_image_path,
            'imageAlt' => $item->image_alt,
            'title' => $item->title,
            'category' => $item->category,
            'publishedAt' => $item->published_at?->locale('id')->translatedFormat('j F Y'),
            'excerpt' => $item->excerpt,
            'href' => $item->url,
        ];
    }
}
