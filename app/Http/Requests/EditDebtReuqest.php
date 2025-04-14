<?php

namespace App\Http\Requests;

use App\Rules\Script;
use Illuminate\Foundation\Http\FormRequest;

class EditDebtReuqest extends FormRequest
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

        if ($this->price != null) {

            $this->merge(['price' => filterPrice($this->price)]);

        }

     }
    public function rules(): array
    {
        return [
            'price' => ['required', 'integer', new Script],
            'id' => ['required', new Script],
        ];
    }
}
