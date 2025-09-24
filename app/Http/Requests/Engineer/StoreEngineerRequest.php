<?php

namespace App\Http\Requests\Engineer;

use Illuminate\Foundation\Http\FormRequest;

class StoreEngineerRequest extends FormRequest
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
            'name'    => 'required|string|max:255',
            'phone'   => 'required|string|max:255',
            'mail'    => 'required|email|max:255',
            'id_team' => 'required|integer|exists:teams,id',
        ];
    }

    public function messages()
    {
        return [
            'name.required'    => 'The name is required.',
            'name.string'      => 'The name must be a text.',
            'name.max'         => 'The name must not exceed 255 characters.',

            'phone.required'   => 'The phone is required.',
            'phone.string'     => 'The phone must be a text.',
            'phone.max'        => 'The phone must not exceed 255 characters.',

            'mail.required'    => 'The email is required.',
            'mail.email'       => 'The email must be a valid email address.',
            'mail.max'         => 'The email must not exceed 255 characters.',

            'id_team.required' => 'The team is required.',
            'id_team.integer'  => 'The team must be a valid ID.',
            'id_team.exists'   => 'The selected team does not exist.',
        ];
    }
}
