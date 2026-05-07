<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'settings' => ['required', 'array'],
            'settings.*.group' => ['required', 'string', 'max:100'],
            'settings.*.key' => ['required', 'string', 'max:100'],
            'settings.*.label' => ['required', 'string', 'max:255'],
            'settings.*.type' => ['required', 'string', 'max:50'],
            'settings.*.value' => ['nullable'],
            'settings.*.is_public' => ['sometimes', 'boolean'],
            'settings.*.sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
