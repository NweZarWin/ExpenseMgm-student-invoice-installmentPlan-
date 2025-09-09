<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcademicYear extends Model
{
    use HasFactory;

    protected $table = 'academic_years';
    protected $fillable = [
        'year_number',
        'batch_id',
        'installment_plan_id',
        'amount',
    ];

   
    public function batch()
    {
        return $this->belongsTo(Batch::class, 'batch_id');
    }

    public function installmentPlan()
    {
        return $this->belongsTo(InstallmentPlan::class, 'installment_plan_id');
    }

    public function students()
    {
        return $this->hasMany(Student::class, 'academic_year_id', 'id');
    }

}
