<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'organization_name' => ['required', 'string', 'max:120'],
            'organization_code' => ['required', 'string', 'max:30', 'alpha_dash'],
            'organization_phone' => ['required', 'string', 'max:30'],
            'organization_address' => ['required', 'string', 'max:500'],
            'currency' => ['required', 'in:IDR,USD'],
            'timezone' => ['required', 'in:Asia/Jakarta,Asia/Makassar,Asia/Jayapura'],
            'auto_print' => ['sometimes', 'boolean'],
        ];
    }
}
