<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SettingRequest extends FormRequest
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
        return [
            'default_currency' => ['required', 'string', 'max:10'],
            'default_order_status' => ['required', Rule::in(config('womt.order_statuses'))],
            'default_whatsapp_template_id' => ['nullable', 'exists:whatsapp_templates,id'],
            'invoice_footer_text' => ['nullable', 'string'],
        ];
    }
}
