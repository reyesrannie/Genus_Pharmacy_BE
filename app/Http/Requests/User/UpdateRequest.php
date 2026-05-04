<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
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
            "account_code" => [
                "required",
                "string",
                $this->route()->user
                    ? "unique:user,account_code," . $this->route()->user
                    : "unique:user,account_code",
            ],
            "scope_order.*.charging_code" => [
                "distinct",
                "required",
                "exists:charging,code,deleted_at,NULL",
            ],
        ];
    }
}
