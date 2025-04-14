<?php

namespace App\Http\Requests;

use App\Repo\Redirect\RedirectRequest;
use App\Rules\Script;
use Illuminate\Foundation\Http\FormRequest;

class   NewVoteRequest extends FormRequest
{

    use RedirectRequest;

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

        if ($this->date_start != null and $this->date_end != null) {

            $this->merge(['date_start' => numberEn($this->date_start)]);
            $this->merge(['date_end' => numberEn($this->date_end)]);

        }


    }

    public function passedValidation()
    {

        if ($this->date_start != null and $this->date_end != null) {

            $this->merge(['date_start' => filterDate($this->date_start)]);
            $this->merge(['date_end' => filterDate($this->date_end)]);

        }


    }
    public function rules(): array
    {
        return [
            'desc' => ['required', 'min:5', 'max:1024', new Script],
            'elt' => ['required', 'min:5', 'max:32', new Script],
            'users' => ['required', new Script],
            'date_end' => ['required', 'regex:/^(14[0-9]{2})-(0[1-9]|1[0-2])-(0[1-9]|[12][0-9]|3[01])$/i', new Script],
            'date_start' => ['required', 'regex:/^(14[0-9]{2})-(0[1-9]|1[0-2])-(0[1-9]|[12][0-9]|3[01])$/i', new Script],
        ];
    }
}
