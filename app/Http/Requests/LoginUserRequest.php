<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginUserRequest extends FormRequest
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
            'email' => "required|email|max:40",
            'password' => "required"
        ];
    }

    public function messages(): array
    {
        return [
            "email.required"=>"Please enter your email",
            "email.email" => "Please enter a valid email address",
            "email.max"=>"You have reached maximum number of characters",
            "password.required"=>"Please enter your password"
      ];
    }
}

