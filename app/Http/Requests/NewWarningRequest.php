<?php

namespace App\Http\Requests;

use App\Rules\Script;
use Illuminate\Foundation\Http\FormRequest;

class NewWarningRequest extends FormRequest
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
            'desc' => ['required', 'min:5' , 'string', 'max:1024', new Script],
            'elt' => ['required', 'min:5' , 'string', 'max:32', new Script],
            'date' => ['required', 'min:5' , 'string', 'max:32', new Script],
            'time' => ['required', 'min:5' , 'string', 'max:32', new Script],
            'title' => ['required', 'min:5' , 'string', 'max:32', new Script],
        ];
    }
}
