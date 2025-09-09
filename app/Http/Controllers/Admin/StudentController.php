<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Student;
use App\Models\batch;

use Illuminate\Http\Request;
use App\Http\Requests\StudentRequest;
use App\Models\InstallmentPlan;
use App\Models\Invoice;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

use Carbon\Carbon;

class StudentController extends Controller
{
    
    public function index(Request $request) 
    {
        $search = $request->input('search');

        $students = Student::with(['academicYear.batch', 'installmentPlan']) // 👈 nested eager load
            ->withCount('invoices')
            ->when($search, function ($q) use ($search) {
                $q->where('student_name', 'like', "%{$search}%")
                ->orWhere('phone_number', 'like', "%{$search}%");
            })
            ->paginate(10);

        $academicYears = AcademicYear::with('batch')->get(); 
        $batches = Batch::all();

        return view('admin.students.index', compact('students', 'academicYears', 'batches'));
    }
    
    public function create()
    {
        abort_if(Gate::denies('student_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $student = new \App\Models\Student(); 
        $academicYears = AcademicYear::with('batch')->get();
        $batches = Batch::all();        
        $installmentPlans = InstallmentPlan::all();
        $academicYears = $academicYears->unique('id');            
        $academicYearsArray = $academicYears
            ->map(fn($y) => [
                'id'         => (int) $y->id,
                'batch_id'   => (int) $y->batch_id,
                'year_label' => "{$y->year_number}",
            ])
            ->unique(fn($y) => $y['batch_id'].'-'.$y['year_label']) 
            ->values()
            ->toArray();


        return view('admin.students.create', compact(
            'student',
            'academicYears',
            'batches',
            'installmentPlans',
            'academicYearsArray',
            
        ));
    }

    public function edit(Student $student)
    {
        abort_if(Gate::denies('student_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $student->load(['academicYear.batch', 'installmentPlan']);
        $academicYears = AcademicYear::with('batch')->get();
        $batches = Batch::all();
        $installmentPlans = InstallmentPlan::all();
        $paymentMethods = config('status.payment_method');
        $paymentMethod = old('payment_method', array_key_first($paymentMethods));
        
        $academicYearsArray = $academicYears->map(fn($y) => [
        'id' => (int) $y->id,
        'batch_id' => (int) $y->batch_id,
        'year_label' => "{$y->year_number}",
        ])->values()->toArray();

        return view('admin.students.edit', compact(
            'student',
            'academicYears',
            'batches',
            'installmentPlans',
            'paymentMethods',
            'paymentMethod',
            'academicYearsArray'
        ));
    }

    public function store(StudentRequest $request)
    {
        $data = $request->validated();
        unset($data['batch_id'], $data['year_number'], $data['installment_plan_id']); // optional, safe

        Student::create($data);

        return redirect()->route('admin.students.index')
            ->with('success', 'Student created successfully.');
    }

    public function update(StudentRequest $request, Student $student)
    {
        abort_if(Gate::denies('student_update'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $data = $request->validated();

      
        if (!$request->has('custom_plan_toggle') || $request->installment_plan_id == 1) {
            $data['installment_plan_id'] = 1;
            $data['custom_plan'] = null;
        } else {
            $data['installment_plan_id'] = 1;
            $data['custom_plan'] = $request->installment_plan_id;
        }

      
        $student->update($data);

        return redirect()->route('admin.students.index')
            ->with('success', 'Student updated successfully.');
    }

    public function show($id)
    {
        abort_if(Gate::denies('student_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $student = Student::with([
            'academicYear.installmentPlan',
            'invoices' => function($query) {
                $query->where('status', 1); 
                $query->with(['academicYear', 'student']); 
            }
        ])->findOrFail($id);

        $amount = $student->academicYear?->amount ?? 'N/A';
        $paymentMethod = config('status.payment_method')[$student->payment_method ?? 1] ?? 'N/A';

        return view('admin.students.show', compact('student', 'amount', 'paymentMethod'));
    }

    public function destroy(Student $student)
    {
        abort_if(Gate::denies('student_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $student->delete();
        return redirect()->route('admin.students.index')->with('success', 'Student deleted successfully.');
    }
    
    public function updateStatus(Request $request)
    {
        $validated = $request->validate([
            'student_id'   => 'required|exists:students,id',
            'status'       => 'required|in:0,1', // integer အတိုင်း validate
            'resign_date'  => 'nullable|date|required_if:status,1',
        ]);

        $student = Student::findOrFail($validated['student_id']);
        $student->status = (int) $validated['status'];

         if ($student->status === 1) {
            $student->resign_date = Carbon::parse($validated['resign_date'])->format('Y-m-d');
            }  
            else {            
                $student->resign_date = null;
            }
        $student->save();

        return redirect()->back()->with('success', 'Student status updated successfully.');
    }

    public function getByBatch($batchId)
    {
        $students = Student::whereHas('academicYear', function($query) use ($batchId) {
        $query->where('batch_id', $batchId);
        })->get();
        $result = $students->pluck('student_name', 'id');

        return response()->json($result);
    }

}
