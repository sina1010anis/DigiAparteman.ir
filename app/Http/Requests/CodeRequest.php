<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CodeRequest extends FormRequest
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

        if (count($this->code) == 4) {

            if ($this->code[0] != null and $this->code[1] != null and $this->code[2] != null and $this->code[3] != null) {

                if (strlen($this->code[0]) == 1 and strlen($this->code[1]) == 1 and strlen($this->code[2]) == 1 and strlen($this->code[3]) == 1) {

                    if (is_int(intval($this->code[0])) and is_int(intval($this->code[1])) and is_int(intval($this->code[2])) and is_int(intval($this->code[3]))) {

                        $number = $this->code = implode('', $this->code);

                        $this->merge([
                            'code' => intval($number),
                        ]);

                    }else {

                        $this->merge([
                            'code' => null,
                        ]);

                    }

                }else {
                    $this->merge([
                        'code' => null,
                    ]);
                }

            }else {

                $this->merge([
                    'code' => null,
                ]);
            }


        }else {

            $this->merge([
                'code' => null,
            ]);
        }

    }
    public function rules(): array
    {
        return [
            'code' => ['required', 'integer']
        ];
    }
}
