<?php

namespace App\Http\Requests;

use App\Rules\Script;
use Illuminate\Foundation\Http\FormRequest;

class IfModeCostRequest extends FormRequest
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
            'cost_id' => [new Script, 'integer', 'required'],
            'if_mode.home_room_bet.*' => [new Script, 'max:4',  'required_if:home_room_up_bet,present'],
            'if_mode.home_room_down' => [new Script, 'max:4',  'required_if:home_room_down,present'],
            'if_mode.home_room_up' => [new Script, 'max:4',  'required_if:home_room_up,present'],
            'if_mode.home_family_bet.*' => [new Script, 'max:4',  'required_if:home_family_up_bet,present'],
            'if_mode.home_family_down' => [new Script, 'max:4',  'required_if:home_family_down,present'],
            'if_mode.home_family_up' => [new Script, 'max:4',  'required_if:home_family_up,present'],
            'if_mode.home_size_bet.*' => [new Script, 'max:4',  'required_if:home_size_down_bet,present'],
            'if_mode.home_size_down' => [new Script, 'max:4',  'required_if:home_size_down,present'],
            'if_mode.home_size_up' => [new Script, 'max:4',  'required_if:home_size_up,present'],
            'if_mode.home_type' => [new Script],
            'if_mode.home_parking' => [new Script],
            'if_mode.home_store' => [new Script],
            'if_mode.home_block' => [new Script],
        ];
    }
}
