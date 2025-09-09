<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Batch extends Model
{
    use HasFactory;

    protected $fillable = [
        'batch_name',
        'start_year',
        'end_year',
    ];

//     public function academicYear()
// {
//     return $this->hasOne(AcademicYear::class, 'batch_id'); 
//     // အကယ်၍ academic_years table ထဲမှာ batch_id column ရှိရင်
// }
public function academicYears()
    {
        return $this->hasMany(AcademicYear::class, 'batch_id');
    }

    // Batch → Students (through AcademicYear)
    public function students()
    {
        return $this->hasManyThrough(Student::class, AcademicYear::class);
    }
}
