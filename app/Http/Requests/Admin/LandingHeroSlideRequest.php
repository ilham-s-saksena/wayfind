<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Unique;

class LandingHeroSlideRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'key' => ['nullable', 'string', 'max:100', 'alpha_dash', $this->uniqueKey('landing_hero_slides')],
            'eyebrow' => ['nullable', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'is_active' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_image' => ['boolean'],
            'actions' => ['nullable', 'array'],
            'actions.*.label' => ['required', 'string', 'max:100'],
            'actions.*.url' => ['required', 'string', 'max:255'],
            'actions.*.variant' => ['required', 'in:primary,secondary'],
            'actions.*.icon' => ['required', 'in:map,education'],
        ];
    }

    protected function uniqueKey(string $table): Unique
    {
        $record = $this->route('slide');

        return (new Unique($table, 'key'))->ignore($record?->id);
    }
}
