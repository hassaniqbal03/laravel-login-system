<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
    public function rules()
{
    return [
        'username' => 'required|string|min:3|max:50',
        'email' => 'required|email|unique:users,email',
        'password' => [
            'required',
            'min:8',
            'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).+$/'
        ],
        'profile_picture' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        'document' => 'required|file|mimes:pdf|max:5120',
        'dob' => 'required|date',
        'color' => 'nullable|string',
        'feedback' => 'nullable|string',
    ];
}

}
