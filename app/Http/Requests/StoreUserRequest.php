<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rule;
class StoreUserRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
        'public_key' => 'required|unique:users,public_key|string|max:2048'
           // 'pseudo' => 'required|string',
           /** 'password' => Password::min(8)
                         *->letters()
                         *->mixedCase()
                         *->numbers()
                         *->symbols()
                                       **/ 
        ];
                 
    }
}
