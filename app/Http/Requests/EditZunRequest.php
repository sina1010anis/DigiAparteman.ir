<?php

namespace App\Http\Requests;

use App\Rules\Script;
use Illuminate\Foundation\Http\FormRequest;

class EditZunRequest extends FormRequest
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
            'title_zun' => [ new Script, 'required', 'min:3', 'max:32'],
            'color_zun' => [ new Script, 'required', 'hex_color'],
            'id_zun' => [ new Script, 'required', 'integer'],
        ];
    }

    public function messages()
    {
        return [
            'color_zun.hex_color' => 'لطفا کد رنگ را به درستی وارد کنید.'
        ];
    }
}
