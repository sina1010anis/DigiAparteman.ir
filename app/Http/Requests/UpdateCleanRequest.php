<?php

namespace App\Http\Requests;

use App\Rules\Script;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCleanRequest extends FormRequest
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
            'desc' => ['required', 'min:5','max:1024',  new Script],
            'title' => ['required', 'min:5','max:32',  new Script],
            'price' => ['required','integer', new Script],
            'status' => ['required', 'min:5','max:32',  new Script],
        ];
    }
}
