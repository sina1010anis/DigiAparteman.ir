<?php

namespace App\Http\Requests;

use App\Rules\Script;
use Illuminate\Foundation\Http\FormRequest;

class EditAdmin extends FormRequest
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
            'p_l' => ['required', 'max:128', 'min:8', new Script],
            'p_n' => ['required', 'max:128', 'min:8', new Script],
            'u_l' => ['required', 'max:128', 'min:8', new Script],
            'u_n' => ['required', 'max:128', 'min:8', new Script]
        ];
    }
}
