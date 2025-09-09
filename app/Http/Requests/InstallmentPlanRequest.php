<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InstallmentPlanRequest extends FormRequest
{
    public function authorize()
    {
        return true; // လိုအပ်သလို permission စစ်စရာပါမယ်
    }

    public function rules()
    {
        return [
            'plan_name' => 'required|string|max:100',
            'number_of_installments' => 'required|integer|min:1',
        ];
    }
}
