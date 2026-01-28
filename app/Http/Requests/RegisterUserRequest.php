<?php

namespace App\Http\Requests;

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
            'name' => 'required|max:20',
            'surname' => 'required|max:30',
            'email' => "required|email|max:40|unique:users,email",
            'password' => "required|min:8"
        ];
    }

    public function messages(): array
    {
        return [
            "name.max"=>'You have reached maximum number of characters',
            "name.required"=>'Please enter your name',
            "surname.max"=>'You have reached maximum number of characters',
            "surname.required"=>'Please enter your surname',
            "email.required"=>"Please enter your email",
            "email.email" => "Please enter a valid email address",
            "email.max"=>"You have reached maximum number of characters",
            "password.min"=>"Password has to have at least 8 caracters",
            "password.required"=>"Please enter your password"
      ];
    }
}
