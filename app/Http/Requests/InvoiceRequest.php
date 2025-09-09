<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InvoiceRequest extends FormRequest
{
    public function authorize()
    {
       
        return true;
    }

    public function rules()
{
    return [
        'student_id' => 'required|exists:students,id',
        'academic_year_id' => 'nullable|exists:academic_years,id',
        // 'batch_id' => 'nullable|exists:batches,id',  // <= ဒီလိုရမယ်

        'installment_number' => 'required|integer|min:1',
        'amount_paid' => 'required|numeric|min:0',
        'payment_date' => 'required|date',
        'payment_method' => 'required|in:'.implode(',', array_keys(config('status.payment_method'))),
    ];
}

}
