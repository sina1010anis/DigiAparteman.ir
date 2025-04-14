<?php

namespace App\Http\Requests;

use App\Rules\Script;
use Illuminate\Foundation\Http\FormRequest;

class NewUserRequest extends FormRequest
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
            'mobile' => [new Script, 'required', 'min:11', 'max:11', 'regex:/^09[0-9]{9}$/'],
            'name' => [new Script, 'required', 'min:2', 'max:25'],
            'total_debt' => [new Script, 'max:25'],
            'home_size' => [new Script, 'max:4'],
            'home_family' => [new Script, 'max:2'],
            'home_room' => [new Script, 'max:2'],
            'home_parking' => [new Script],
            'home_type' => [new Script],
            'home_store' => [new Script],
        ];
    }
}
