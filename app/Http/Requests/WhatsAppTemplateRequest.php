<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class WhatsAppTemplateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasRole('super_admin', 'business_admin', 'sales_staff');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $templateId = data_get($this->route('whatsapp_template'), 'id', $this->route('whatsapp_template'));
        $businessId = $this->user()?->business_id;

        return [
            'template_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('whatsapp_templates', 'template_name')
                    ->where(fn ($query) => $query->where('business_id', $businessId))
                    ->ignore($templateId),
            ],
            'template_type' => ['required', Rule::in(config('womt.template_types'))],
            'category' => ['nullable', Rule::in(config('womt.template_categories'))],
            'language' => ['nullable', 'string', 'max:20'],
            'message_body' => ['required', 'string'],
            'status' => ['required', Rule::in(array_keys(config('womt.business_statuses')))],
            'approval_status' => ['nullable', Rule::in(config('womt.template_approval_statuses'))],
            'meta_template_id' => ['nullable', 'string', 'max:255'],
            'is_default' => ['nullable', 'boolean'],
        ];
    }
}
