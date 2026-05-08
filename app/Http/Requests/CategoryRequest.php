<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return (bool) $this->user()?->canManageProducts();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $categoryId = data_get($this->route('category'), 'id', $this->route('category'));
        $businessId = $this->user()?->business_id;

        return [
            'category_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'category_name')
                    ->where(fn ($query) => $query->where('business_id', $businessId))
                    ->ignore($categoryId),
            ],
            'category_image' => ['nullable', 'image', 'max:2048'],
            'status' => ['required', Rule::in(array_keys(config('womt.product_statuses')))],
        ];
    }
}
