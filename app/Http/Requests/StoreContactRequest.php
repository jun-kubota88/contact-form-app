<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name' => ['required'],
            'last_name' => ['required'],
            'gender' => ['required'],
            'email' => ['required'],
            'tel' => ['required'],
            'address' => ['required'],
            'building' => ['nullable'],
            'category_id' => ['required'],
            'tag_ids' => ['nullable'],
            'detail' => ['required'],
        ];
    }
}
