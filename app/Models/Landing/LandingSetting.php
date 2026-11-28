<?php

namespace App\Models\Landing;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class LandingSetting extends Model
{
    use HasUuids;

    protected $fillable = [
        'site_title',
        'logo_path',
        'fallback_image_path',
        'footer_statement',
        'footer_service_description',
        'footer_copyright_name',
        'footer_information_label',
        'footer_contact_href',
        'footer_privacy_href',
        'footer_sitemap_href',
    ];

    public static function current(): self
    {
        return static::query()->firstOrCreate([], [
            'site_title' => 'TVRI Kalimantan Barat',
            'logo_path' => '/images/TVRI.svg',
            'fallback_image_path' => '/images/landing-placeholder.svg',
        ]);
    }
}
