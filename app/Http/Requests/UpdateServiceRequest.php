<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateServiceRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'icon' => 'required|string|max:100',
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('services')->ignore($this->service->id),
            ],
            'short_description' => 'required|string',
            'heading' => 'required|string|max:255',
            'status' => 'required|boolean',
            'portfolios' => 'nullable|array',
            'portfolios.*' => 'exists:portfolios,id',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'icon.required' => 'The icon field is required.',
            'name.required' => 'The name field is required.',
            'name.unique' => 'This service name already exists.',
            'short_description.required' => 'The short description is required.',
            'heading.required' => 'The heading is required.',
            'status.required' => 'The status field is required.',
        ];
    }
}
