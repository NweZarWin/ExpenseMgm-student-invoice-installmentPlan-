<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StudentRequest extends FormRequest
{
    public function authorize()
    {
        return true;  // authorization logic လိုရင် ဒီမှာရေးနိုင်ပါသည်
    }

   public function rules()
    {
        return [
            'student_name'      => 'required|string|max:255',
            'academic_year_id'  => 'required|integer|exists:academic_years,id',
            'installment_plan_id' => 'nullable|exists:installment_plans,id',
            //'batch_id'          => 'required|exists:batches,id',
            'custom_plan'       => 'nullable|integer|exists:installment_plans,id',
            'phone_number'      => 'nullable|string|max:20',
            'address'           => 'nullable|string|max:500',
            'status' => 'required|integer|in:0,1',
            // 'resign_date'       => 'nullable|date', 
            // Conditional validation
            'resign_date' => [
                'nullable',
                'date',
                
                function ($attribute, $value, $fail) {
                    $status = request()->input('status');

                    // Status = 1 => Resign
                    if ($status == 1 && empty($value)) {
                        $fail('Resign date is required when status is Resign.');
                    }

                    // Status = 0 => Active
                    if ($status == 0 && !empty($value)) {
                        $fail('Active student cannot have a resign date.');
                    }
                },
                ],  
        ];
    }
    protected function prepareForValidation()
    {
        // Default / custom plan logic
        if ($this->has('installment_plan_id')) {
            if ((int) $this->installment_plan_id === 1) {
                $this->merge([
                    'custom_plan' => null,
                ]);
            } else {
                $this->merge([
                    'custom_plan' => (int) $this->installment_plan_id,
                ]);
            }
        }
    }
}
