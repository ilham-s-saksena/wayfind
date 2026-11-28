<?php

namespace App\Http\Controllers\Admin\Landing;

use App\Http\Controllers\Controller;
use App\Models\Landing\LandingLabel;
use App\Models\Landing\LandingNavigationItem;
use App\Models\Landing\LandingProfileFact;
use App\Models\Landing\LandingSetting;
use App\Models\Landing\LandingSocialLink;
use App\Support\LandingImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SettingController extends Controller
{
    public function update(Request $request, LandingImage $images): RedirectResponse
    {
        $validated = $request->validate([
            'site_title' => ['required', 'string', 'max:255'],
            'footer_statement' => ['nullable', 'string', 'max:255'],
            'footer_service_description' => ['nullable', 'string', 'max:1000'],
            'footer_copyright_name' => ['nullable', 'string', 'max:255'],
            'footer_information_label' => ['nullable', 'string', 'max:500'],
            'footer_contact_href' => ['nullable', 'string', 'max:255'],
            'footer_privacy_href' => ['nullable', 'string', 'max:255'],
            'footer_sitemap_href' => ['nullable', 'string', 'max:255'],
            'logo' => ['nullable', 'file', 'mimes:svg,png,jpg,jpeg,webp', 'max:2048'],
            'labels' => ['nullable', 'array'],
            'labels.*.id' => ['required', 'string', 'exists:landing_labels,id'],
            'labels.*.label' => ['required', 'string', 'max:500'],
        ]);

        $settings = LandingSetting::current();
        $logo = $images->resolve($request->file('logo'), $settings->logo_path, false);

        DB::transaction(function () use ($settings, $validated, $logo): void {
            $settings->update([
                ...collect($validated)->except(['logo', 'labels'])->all(),
                'logo_path' => $logo,
            ]);

            foreach ($validated['labels'] ?? [] as $label) {
                LandingLabel::whereKey($label['id'])->update(['label' => $label['label']]);
            }
        });

        return back()->with('success', 'Pengaturan situs berhasil disimpan.');
    }

    public function storeNavigation(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:100'],
            'url' => ['required', 'string', 'max:255'],
            'group' => ['required', 'in:main,utility'],
            'is_active' => ['boolean'],
        ]);

        LandingNavigationItem::create([
            ...$validated,
            'key' => (string) Str::uuid(),
            'is_active' => (bool) ($validated['is_active'] ?? true),
            'sort_order' => LandingNavigationItem::where('group', $validated['group'])->max('sort_order') + 1,
        ]);

        return back()->with('success', 'Menu navigasi ditambahkan.');
    }

    public function updateNavigation(Request $request, LandingNavigationItem $item): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:100'],
            'url' => ['required', 'string', 'max:255'],
            'is_active' => ['boolean'],
        ]);

        $item->update([
            'label' => $validated['label'],
            'url' => $validated['url'],
            'is_active' => (bool) ($validated['is_active'] ?? true),
        ]);

        return back()->with('success', 'Menu navigasi diperbarui.');
    }

    public function destroyNavigation(LandingNavigationItem $item): RedirectResponse
    {
        $item->delete();

        return back()->with('success', 'Menu navigasi dihapus.');
    }

    public function storeSocial(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'platform' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:landing_social_links,platform'],
            'label' => ['required', 'string', 'max:100'],
            'url' => ['required', 'string', 'max:255'],
            'is_active' => ['boolean'],
        ]);

        LandingSocialLink::create([
            ...$validated,
            'is_active' => (bool) ($validated['is_active'] ?? true),
            'sort_order' => LandingSocialLink::max('sort_order') + 1,
        ]);

        return back()->with('success', 'Media sosial ditambahkan.');
    }

    public function updateSocial(Request $request, LandingSocialLink $social): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:100'],
            'url' => ['required', 'string', 'max:255'],
            'is_active' => ['boolean'],
        ]);

        $social->update([
            'label' => $validated['label'],
            'url' => $validated['url'],
            'is_active' => (bool) ($validated['is_active'] ?? true),
        ]);

        return back()->with('success', 'Media sosial diperbarui.');
    }

    public function destroySocial(LandingSocialLink $social): RedirectResponse
    {
        $social->delete();

        return back()->with('success', 'Media sosial dihapus.');
    }

    public function storeFact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:100'],
            'value' => ['required', 'string', 'max:255'],
        ]);

        LandingProfileFact::create([
            ...$validated,
            'key' => (string) Str::uuid(),
            'sort_order' => LandingProfileFact::max('sort_order') + 1,
        ]);

        return back()->with('success', 'Fakta profil ditambahkan.');
    }

    public function updateFact(Request $request, LandingProfileFact $fact): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:100'],
            'value' => ['required', 'string', 'max:255'],
        ]);

        $fact->update($validated);

        return back()->with('success', 'Fakta profil diperbarui.');
    }

    public function destroyFact(LandingProfileFact $fact): RedirectResponse
    {
        $fact->delete();

        return back()->with('success', 'Fakta profil dihapus.');
    }
}
