<?php

namespace App\Http\Requests;

use App\Rules\Script;
use Illuminate\Foundation\Http\FormRequest;

class EditProfileMobileRequest extends FormRequest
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
            'id' => [new Script, 'required', 'integer'],
            'mobile' => [new Script, 'required', 'unique:users', 'regex:/^0\d{10}$/i']
        ];
    }

    public function messages()
    {
        return [

            'mobile.regex' => "شماره موبایل معتبر نمی باشد",
            'mobile.required' => "شماره موبایل وارد شده تکراری است"

        ];
    }
}
