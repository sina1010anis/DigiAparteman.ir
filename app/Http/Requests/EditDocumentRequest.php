<?php

namespace App\Http\Requests;

use App\Rules\Script;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;

class EditDocumentRequest extends FormRequest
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
            'title_doc' => [ new Script],
            'desc_doc' => [ new Script],
            'id' => ['required', 'integer'],
            'zun_id_doc' => ['required', 'integer'],
            'photo_doc' =>[
                File::types(['png', 'jpg', 'jpeg'])
                    ->max('5mb')
                ],
        ];
    }
}
