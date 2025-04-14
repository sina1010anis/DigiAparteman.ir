<?php

namespace App\Http\Requests;

use App\Rules\Script;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;

class EditBillPrivateRequest extends FormRequest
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
            'price' => [new Script],
            'code_sharing' => [ new Script],
            'code_pay' => [ new Script],
            'title' => [ new Script],
            'image' =>[
                File::types(['png', 'jpg', 'jpeg'])
                    ->max('5mb')
                ],
        ];
    }
}
