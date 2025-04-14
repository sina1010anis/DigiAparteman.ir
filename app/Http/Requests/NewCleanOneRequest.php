<?php

namespace App\Http\Requests;

use App\Rules\Script;
use Illuminate\Foundation\Http\FormRequest;

class NewCleanOneRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation(): void
    {

       if ($this->price != null) {

           $this->merge([
               'price' => filterPrice($this->price),
           ]);
       }

    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required','min:2' , 'max:32',new Script],
            'desc' => ['required','min:4', 'max:1024' ,new Script],
            'price' => ['required','integer', new Script]
        ];
    }
}
