<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:180'],
            'release_year' => ['required', 'integer', 'between:1900,2100'],
            'genre' => ['required', 'string', 'max:120'],
            'episodes' => ['nullable', 'integer', 'min:1', 'max:10000'],
            'aura' => ['required', 'string', 'in:High Energy,Melancholy,Binge Mode'],
            'type' => ['required', 'string', 'in:anime,manga,drama,novel'],
            'synopsis' => ['nullable', 'string', 'max:3000'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'cover_url' => ['nullable', 'url', 'max:2048'],
        ];
    }
}
