<?php

namespace App\Http\Requests\Tenant;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ExtendTenantTrialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('access-platform-admin') ?? false;
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('reason'))) {
            $this->merge(['reason' => trim($this->input('reason'))]);
        }
    }

    public function rules(): array
    {
        return [
            'days' => ['required', 'integer', Rule::in([7, 15, 30, 60, 90])],
            'reason' => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }
}
