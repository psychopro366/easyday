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
    public function rules(): array
    {
        return [
            'name'=>'required|string|max:255',
            'email'=>'required|email|unique:users',
            'gender' => 'required|in:Male,Female,Other',
            'hobbies' => 'required',
            'state' => 'required',
            'city' => 'required',
            'password'=>'required|confirmed|min:6',
            'gender'=>'required',
            'profile'=>'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'address' => 'required'
        ];
    }

    public function messages(): array {
        return [
             'gender.required' => 'Please select your gender.'
         ];
    }
}
