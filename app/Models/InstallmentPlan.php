<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InstallmentPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'plan_name',
        'number_of_installments',
    ];

    public $timestamps = false;

    // 🔗 Relationship: InstallmentPlan → Students
    public function students()
    {
        return $this->hasMany(Student::class, 'academic_year_id', 'id');
        // note: custom_plan_id ကို DB မှာ ဖယ်ထားလိုက်တာကြောင့်
        // Student → AcademicYear → InstallmentPlan path နဲ့ traverse လုပ်မယ်
        // တိုက်ရိုက် connection မလိုအပ်ပေမယ့် optional
    }
}
