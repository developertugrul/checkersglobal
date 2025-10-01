<?php

namespace App\Http\Requests\Admin\Agencies;

use App\Models\Agencies\Agencies;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AgencyUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $routeAgency = $this->route('agency');
        $agencyId = $routeAgency instanceof Agencies ? $routeAgency->getKey() : $routeAgency;

        return [
            'name' => ['required', 'string', 'max:255'],
            'owner_id' => ['required', 'exists:users,id'],
            'referrer_id' => ['nullable', 'exists:agencies,id'],
            'unique_referrer_code' => ['nullable', 'string', 'max:50', Rule::unique('agencies', 'unique_referrer_code')->ignore($agencyId)],
            'commission_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'is_active' => ['sometimes', 'boolean'],
            'is_approved' => ['sometimes', 'boolean'],
            'can_borrow' => ['sometimes', 'boolean'],
            'debt_limit' => ['required', 'numeric', 'min:0'],
            'current_debt' => ['required', 'numeric', 'min:0'],
            'payment_period' => ['required', 'integer', 'min:1', 'max:365'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
            'is_approved' => $this->boolean('is_approved'),
            'can_borrow' => $this->boolean('can_borrow'),
        ]);
    }
}
