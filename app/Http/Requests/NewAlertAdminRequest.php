<?php

namespace App\Http\Requests;

use App\Rules\Script;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;

class NewAlertAdminRequest extends FormRequest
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
            'img' =>
            File::types(['png', 'jpg', 'jpeg'])
                ->max('5mb'),

            'desc' => ['required','string','min:3','max:2048',new Script],
            'title' => ['required','string','min:3','max:32',new Script],

        ];
    }

    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        if (!is_null($this->img_uploaded_name)) {
            $this->deleteTempFile($this->img_uploaded_name);
        }

        throw new \Illuminate\Http\Exceptions\HttpResponseException(
            redirect()->back()
                ->withErrors($validator)
                ->withInput()
        );
    }


    private function deleteTempFile($fileName)
    {
        $path = storage_path("app/public/temp/{$fileName}");

        if (file_exists($path)) {
            unlink($path);
        }
    }
}
