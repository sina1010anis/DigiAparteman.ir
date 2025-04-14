<?php

namespace App\Http\Requests;

use App\Rules\Script;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;


class NewCostAdminRequst extends FormRequest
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
    public function prepareForValidation()
    {

       if ($this->total_price != null) {

            $this->merge(['total_price' => filterPrice($this->total_price)]);

       }

    }
    public function rules(): array
    {
        return [
            'total_price' => ['required','min:4','integer' , new Script],
            'title' => ['required', 'min:5', 'max:32', new Script, 'string'],
            'exp_date' => ['required', new Script, 'string'],
            'type' => ['required', new Script],
            'category_id' => ['required'],
            'img_cost' =>
                File::types(['png', 'jpg', 'jpeg'])
                    ->max('5mb'),
            'img_pay' =>
                File::types(['png', 'jpg', 'jpeg'])
                    ->max('5mb')
        ];
    }

    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        if (!is_null($this->img_cost_uploaded_name)) {
            $this->deleteTempFile($this->img_cost_uploaded_name);
        }

        if (!is_null($this->img_pay_uploaded_name)) {
            $this->deleteTempFile($this->img_pay_uploaded_name);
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
