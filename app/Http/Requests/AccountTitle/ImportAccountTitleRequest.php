<?php

namespace App\Http\Requests\AccountTitle;

use Illuminate\Foundation\Http\FormRequest;

class ImportAccountTitleRequest extends FormRequest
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
            "*.code" => [
                "required",
                "string",
                $this->route()->account_title
                    ? "unique:account_title,code," .
                        $this->route()->account_title
                    : "unique:account_title,code",
            ],
        ];
    }

    public function attributes()
    {
        return [
            "*.code" => "code",
        ];
    }

    public function message()
    {
        return [
            ".unique" => ":Attribute is already been taken.",
        ];
    }
}
