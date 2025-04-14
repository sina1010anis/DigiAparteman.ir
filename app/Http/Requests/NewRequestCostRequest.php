<?php

namespace App\Http\Requests;

use App\Rules\Script;
use Illuminate\Foundation\Http\FormRequest;

class NewRequestCostRequest extends FormRequest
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
            'title' => ['required','string','min:3','max:32', new Script],
            'elt' => ['required','string','min:3','max:256', new Script],
            'desc' => ['required','string','min:3','max:1024',new Script],
            'price' => ['required', new Script, 'integer'],
            'time' => ['required','string','min:3','max:32', new Script],
            'category_id' => 'required|integer',
        ];
    }
}
