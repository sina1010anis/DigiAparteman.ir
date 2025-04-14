<?php

namespace App\Http\Requests;

use App\Rules\Script;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;

class RequestZarin extends FormRequest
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
            'img_cart' => [File::types(['png', 'jpg', 'jpeg'])->max('5mb'), 'required'],
            'img_form' => [File::types(['png', 'jpg', 'jpeg'])->max('5mb'), 'required'],
            'shaba' => ['required', new Script, 'string'],
            'home' => ['required', new Script, 'string', 'min:5', 'max:2048'],
            'post' => ['required', new Script, 'string' ,'min:5' ,'max:512'],
            'phone' => ['required', new Script, 'string','min:5' ,'max:512'],
        ];
    }
    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        if (!is_null($this->img_cart_uploaded_name)) {
            $this->deleteTempFile($this->img_cart_uploaded_name);
        }

        if (!is_null($this->img_form_uploaded_name)) {
            $this->deleteTempFile($this->img_form_uploaded_name);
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
