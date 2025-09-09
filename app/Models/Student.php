<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
    'student_name',
    'academic_year_id',
    'batch_id',
    'custom_plan',   
    'phone_number',
    'address',
    'status',
    'resign_date',
    ];

    public $timestamps = false;

    protected $dates = [
        'resign_date',
        'created_at',
        'updated_at',
    ];
    
     protected $casts = [
        'resign_date' => 'date',
            'custom_plan' => 'integer',

         'status' => 'integer',
    ];
    protected $with = ['academicYear.batch', 'installmentPlan'];

    const STATUS_ACTIVE = 0;
    const STATUS_RESIGN = 1;

     public function isActive()
    {
        return $this->status == self::STATUS_ACTIVE;
    }
    public function getStatusLabelAttribute()
    {
        return $this->isActive() ? 'Active' : 'Resign';
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class, 'academic_year_id','id');
    }
   
    public function batch()
    {
        return $this->belongsTo(Batch::class, 'batch_id', 'id');
    }
   
    public function installmentPlan()
    {
        return $this->belongsTo(InstallmentPlan::class, 'custom_plan'); 
        
    }

    public function getInstallmentPlanAttribute()
    {
        return $this->academicYear?->installmentPlan ?? null;
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);

    }

    public function customPlan()
    {
        return $this->belongsTo(InstallmentPlan::class, 'custom_plan');
    }
    
    public function setCustomPlanAttribute($value)
    {
        $toggleOn = request()->has('custom_plan_toggle');
        $this->attributes['custom_plan'] = (!$toggleOn || $value == 1) ? null : $value;
    }

}
