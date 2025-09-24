<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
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
            'name'     => 'sometimes|string|max:255',
            'email'    => 'sometimes|string|email|max:255|unique:users,email',
            'password' => 'sometimes|string|min:8'
        ];
    }

    public function messages()
    {
        return [
            'name.string' => 'The name must be a text.',
            'name.max'    => 'Must not exceed 255 characters.',

            'email.string'   => 'The email must be a string.',
            'email.max'      => 'Must not exceed 255 characters.',
            'email.unique'   => 'There is already a user with that email.',

            'password.string'   => 'The password must be a string.',
            'password.min'      => 'Must include at least 8 characters.'
        ];
    }
}
