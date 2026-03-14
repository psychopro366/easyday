<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class UpdateRequest extends FormRequest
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
            'name' => 'sometimes|required|string',
            'email' => ['required', 'email', 

            Rule::unique('users', 'email')->ignore($this->user->id)
            ],
            'gender' => 'sometimes|required',
            'hobbies' => 'sometimes|required',
            'state' => 'sometimes|required',
            'city' => 'sometimes|required',
            'profile' => 'sometimes|required|image|mimes:png,jpg,jpeg|max:2048',
            'address' => 'required'
        ];
    }
}
