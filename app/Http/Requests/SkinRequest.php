<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SkinRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'price' => 'integer',
        ];
    }
}
