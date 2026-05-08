<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SubscriptionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return (bool) $this->user()?->isSuperAdmin();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'business_id' => ['required', 'exists:businesses,id'],
            'plan_id' => ['required', 'exists:plans,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'billing_cycle' => ['required', Rule::in(['monthly', 'yearly'])],
            'status' => ['required', Rule::in(array_keys(config('womt.subscription_statuses')))],
            'order_limit_override' => ['nullable', 'integer', 'min:0'],
            'product_limit_override' => ['nullable', 'integer', 'min:0'],
            'user_limit_override' => ['nullable', 'integer', 'min:0'],
            'whatsapp_message_limit_override' => ['nullable', 'integer', 'min:0'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
