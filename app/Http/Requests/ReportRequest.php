<?php

namespace App\Http\Requests;

use App\Rules\Script;
use Illuminate\Foundation\Http\FormRequest;

class ReportRequest extends FormRequest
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
    public function prepareForValidation()
    {

        if ($this->date_e != null) {

            $this->merge(['date_e' => filterDate(numberEn($this->date_e))]);

        }
        if ($this->date_s != null) {

            $this->merge(['date_s' => filterDate(numberEn($this->date_s))]);

        }
    }

    public function rules(): array
    {
        return [
            'date_e' => [new Script, 'required', 'min:10', 'max:10', 'regex:/^(19|20)\d{2}-(0[1-9]|1[0-2])-(0[1-9]|[12]\d|3[01])$/i'],
            'date_s' => [new Script, 'required', 'min:10', 'max:10', 'regex:/^(19|20)\d{2}-(0[1-9]|1[0-2])-(0[1-9]|[12]\d|3[01])$/i'],
            'model'  => [new Script, 'required', 'string', 'regex:/^App\\\\Models\\\\[A-Za-z_][A-Za-z0-9_]*$/i'],
        ];
    }
}
