<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CourierRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasRole('super_admin', 'business_admin');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $courierId = data_get($this->route('courier'), 'id', $this->route('courier'));
        $businessId = $this->user()?->business_id;

        return [
            'courier_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('couriers', 'courier_name')
                    ->where(fn ($query) => $query->where('business_id', $businessId))
                    ->ignore($courierId),
            ],
            'contact_number' => ['nullable', 'string', 'max:20'],
            'tracking_url' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(array_keys(config('womt.business_statuses')))],
        ];
    }
}
