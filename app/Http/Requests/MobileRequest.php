<?php

namespace App\Http\Requests;

use App\Rules\ExistsInTable;
use App\Rules\Script;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MobileRequest extends FormRequest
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
            'mobile' => [new Script, 'required', 'min:11', 'max:11', 'regex:/^09[0-9]*$/', new ExistsInTable('users', 'mobile')]

        ];
    }
}
