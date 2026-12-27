<?php

namespace App\Http\Requests;

class UpdateMediaRequest extends StoreMediaRequest
{
    public function rules(): array
    {
        $rules = parent::rules();
        $rules['title'][0] = 'sometimes';
        $rules['release_year'][0] = 'sometimes';
        $rules['genre'][0] = 'sometimes';
        $rules['aura'][0] = 'sometimes';
        $rules['type'][0] = 'sometimes';

        return $rules;
    }
}
