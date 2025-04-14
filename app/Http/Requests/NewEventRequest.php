<?php

namespace App\Http\Requests;

use App\Rules\Script;
use Illuminate\Foundation\Http\FormRequest;

class NewEventRequest extends FormRequest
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

        if ($this->date_s != null and $this->date_e != null and $this->time_s != null and $this->time_e != null) {

            $this->merge(['date_s' => numberEn($this->date_s)]);
            $this->merge(['time_s' => numberEn($this->time_s)]);
            $this->merge(['date_e' => numberEn($this->date_e)]);
            $this->merge(['time_e' => numberEn($this->time_e)]);

        }

    }


    public function rules(): array
    {
        return [
            'title' => [new Script, 'min:5', 'max:32', 'required', 'string'],
            'date_s' => [new Script, 'regex:/^\d{4}-(0[1-9]|1[0-2])-(0[1-9]|[12]\d|3[01])$/i', 'required', 'string'],
            'date_e' => [new Script, 'regex:/^\d{4}-(0[1-9]|1[0-2])-(0[1-9]|[12]\d|3[01])$/i', 'after_or_equal:date_s', 'required', 'string'],
            'time_s' => [new Script, 'regex:/^(\d{4})-(\d{2})-(\d{2})\s(\d{2}):(\d{2}):(\d{2})\s(AM|PM)$/i',  'required', 'string'],
            'time_e' => [new Script, 'regex:/^(\d{4})-(\d{2})-(\d{2})\s(\d{2}):(\d{2}):(\d{2})\s(AM|PM)$/i',  'required', 'string']
        ];
    }

    protected function passedValidation(): void
    {

        $this->merge(['time_s' => numberEnTime($this->time_s), 'time_e' => numberEnTime($this->time_e)]);

        $this->merge(['date_s' => filterDate($this->date_s)]);
        $this->merge(['date_e' => filterDate($this->date_e)]);

    }
}
