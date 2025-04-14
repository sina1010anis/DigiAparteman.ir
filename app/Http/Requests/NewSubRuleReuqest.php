<?php

namespace App\Http\Requests;

use App\Rules\Script;
use Illuminate\Foundation\Http\FormRequest;

class NewSubRuleReuqest extends FormRequest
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
            'body' => ['required', 'min:5', 'max:1024', 'string', new Script],
            'rule_id' => ['required', 'integer', new Script],

        ];
    }
}
