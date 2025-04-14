<?php

namespace App\Http\Requests;

use App\Rules\Script;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;

class NewBillPrivateRequest extends FormRequest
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

       if ($this->price != null) {

           $this->merge([
               'price' => filterPrice($this->price),
           ]);
       }

    }
    public function rules(): array
    {
        return [

            'price' => ['required', 'integer',new Script],
            'code_sharing' => [ 'required', 'min:5', 'max:32',new Script],
            'code_pay' => [ 'required', 'min:5', 'max:32',new Script],
            'title' => [ 'required', 'min:5', 'max:32',new Script],
            'desc' => [ new Script],
            'image' =>[
                File::types(['png', 'jpg', 'jpeg'])
                    ->max('5mb')
                ],

        ];
    }

    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        if (!is_null($this->image_1_uploaded_name)) {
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
