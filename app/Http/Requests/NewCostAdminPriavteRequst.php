<?php

namespace App\Http\Requests;

use App\Rules\ExistsInTable;
use App\Rules\Script;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;

class NewCostAdminPriavteRequst extends FormRequest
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

       if ($this->exp_date != null and $this->total_price != null) {

           $this->merge([
               'exp_date' => numberEn($this->exp_date),
               'total_price' => filterPrice($this->total_price),
           ]);
       }

    }
    public function rules(): array
    {
        return [
            'total_price' => ['required','min:4','min:5', 'max:15',new Script],
            'title' => ['required', 'min:5', 'max:32', new Script],
            'exp_date' => ['required', new Script, 'regex:/^(1[34][0-9]{2})-(0[1-9]|1[0-2])-(0[1-9]|[12][0-9]|3[01])$/i'],
            'type' => ['required', new Script],
            'user_id' => ['required', new Script, 'integer'],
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
