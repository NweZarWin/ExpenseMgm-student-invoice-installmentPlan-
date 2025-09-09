<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'academic_year_id',
        'installment_number',
        'amount_paid',
        'payment_date',
        'payment_method_id',
    ];

    protected $casts = [
        'payment_date' => 'datetime', // $invoice->payment_date->format('Y-m-d')
    ];

    // Student relationship
    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    // AcademicYear relationship
    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class, 'academic_year_id');
    }

    // Batch relationship via AcademicYear
    public function batch()
    {
        return $this->academicYear->batch(); 
        // usage: $invoice->batch->batch_name
    }
}
