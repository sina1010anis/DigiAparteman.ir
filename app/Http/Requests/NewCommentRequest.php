<?php

namespace App\Http\Requests;

use App\Rules\Script;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;

class NewCommentRequest extends FormRequest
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
            'image_1' =>
                File::types(['png', 'jpg', 'jpeg'])
                    ->max('5mb'),
            'image_2' =>
                File::types(['png', 'jpg', 'jpeg'])
                    ->max('5mb'),
            'text' => ['required','string','min:3','max:1024',new Script],

        ];
    }

    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        if (isset($this->image_2_uploaded_name) and !is_null($this->image_2_uploaded_name)) {
            $this->deleteTempFile($this->image_2_uploaded_name);
        }

        if (isset($this->image_1_uploaded_name) and !is_null($this->image_1_uploaded_name)) {
            $this->deleteTempFile($this->image_1_uploaded_name);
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
