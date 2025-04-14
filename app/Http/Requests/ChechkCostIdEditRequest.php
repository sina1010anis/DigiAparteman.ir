<?php

namespace App\Http\Requests;

use App\Rules\Script;
use Illuminate\Foundation\Http\FormRequest;

class ChechkCostIdEditRequest extends FormRequest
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

    public function prepareForValidation(): void
    {

        if ($this->total_price != null) {

            $this->merge([
                'total_price' => intval(filterPrice($this->total_price)),
            ]);
        }

    }
    public function rules(): array
    {
        return [
            'cost_id' => ['required', new Script, 'integer'],
            'total_price' => ['required', new Script, 'min:3', 'integer'],
        ];
    }
}
