<?php

namespace App\Http\Requests\Charging;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            "id_prefix" => "required",
            "id_no" => "required",
            "username" => "required",
            "password" => "required",
            "first_name" => "required",
            "middle_name" => "nullable",
            "last_name" => "required",
            "suffix_name" => "nullable",
        ];
    }
}
