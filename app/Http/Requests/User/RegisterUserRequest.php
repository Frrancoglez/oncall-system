<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class RegisterUserRequest extends FormRequest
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
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8'
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'The name is required.',
            'name.string'   => 'The name must be a text.',
            'name.max'      => 'Must not exceed 255 characters.',

            'email.required' => 'The email is required.',
            'email.string'   => 'The email must be a string.',
            'email.max'      => 'Must not exceed 255 characters.',
            'email.unique'   => 'There is already a user with that email.',
            
            'password.required' => 'The password is required.',
            'password.string'   => 'The password must be a string.',
            'password.min'      => 'Must include at least 8 characters.'
        ];
    }
}
