<?php

namespace App\Http\Requests\OncallType;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTypesRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'description' => 'sometimes|string|max:255',
            'value'       => 'sometimes|numeric'
        ];
    }

    public function messages()
    {
        return [
            'description.string'   => 'The description must be a text.',
            'description.max'      => 'The description must not exceed 255 characters.',
            
            'value.numeric'        => 'The value must be a number.',
        ];
    }
}
