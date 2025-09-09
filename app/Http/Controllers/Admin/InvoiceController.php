<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\Student;
use App\Models\AcademicYear;
use App\Models\Batch;
use App\Models\CashbookTransaction;
use App\Models\InstallmentPlan;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        abort_if(Gate::denies('invoice_access'), 403);
 

        $studentId = $request->query('student_id');

        $invoices = Invoice::when($studentId, function($query, $studentId) {
            return $query->where('student_id', $studentId);
        })->with(['student', 'academicYear','approvedByUser'])->paginate(10);

         // Approve logic
        // if ($request->has('approve_id')) {
        //     $invoice = Invoice::findOrFail($request->approve_id);

        //     if ($invoice->status == 0) { // only pending invoices
        //         $invoice->status = 1;
        //         $invoice->approved_by = auth()->id();
        //         $invoice->save();

        //         // prevent duplicate cashbook row
        //         $exists = CashbookTransaction::where('particular', $invoice->id)->first();
        //         if (!$exists) {
        //             CashbookTransaction::create([
        //                 'cashbook_categories_id' => 1,
        //                 'particular' => $invoice->id,
        //                 'amount' => $invoice->amount_paid,
        //                 'date' => $invoice->payment_date ?? now()->format('Y-m-d'),
        //             ]);
                    
        //         }
        //     }
        // }
        return view('admin.invoices.index', compact('invoices', 'studentId'));
    }

    public function create(Request $request)
    {
        abort_if(Gate::denies('invoice_create'), 403);

        // dd($request);
         // dd($request->all());
        //$students = Student::all();
        $students = Student::where('status', 'active')->get();
        $academicYears = AcademicYear::all();
        $batches = Batch::with('academicYears')->get();

        $selectedStudent = null;
        $selectedBatchId = null;

        $studentId = $request->query('student_id');
        if ($studentId) {
            $selectedStudent = Student::with('academicYear.batch')->find($studentId);
            
            // Block if student not found or inactive
            if (!$selectedStudent || $selectedStudent->status !== 'active') {
                return redirect()->back()->with('error', 'Cannot create invoice for inactive or missing student.');
            }
            if ($selectedStudent && $selectedStudent->academicYear) {
                $selectedBatchId = $selectedStudent->academicYear->batch->id ?? null;
            }

           
        }
        
        return view('admin.invoices.create', compact(
            'students',
            'academicYears',
            'batches',
            'selectedStudent',
            'selectedBatchId'
        ));
       
    }

    public function nextInstallment($studentId)
    {
        if (!$studentId) {
            return response()->json(['error' => 'Missing student ID'], 400);
        }

        // Student-specific last invoice
        $lastInvoice = Invoice::where('student_id', $studentId)
            ->orderBy('installment_number', 'desc')
            ->first();

        $nextInstallment = $lastInvoice ? $lastInvoice->installment_number + 1 : 1;

        return response()->json([
            'next_installment' => $nextInstallment
        ]);
    }

    public function store(Request $request)
    {
        //dd($request->all());
        //$student = Student::findOrFail($request->student_id);
        
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'installment_number' => 'required|integer',
            'amount_paid' => 'required|numeric',
            'payment_method' => 'required|in:'.implode(',', array_keys(config('status.payment_method'))),
            'payment_date' => 'required|date',
        ]);

        $data = $request->only([
            'student_id',
            'academic_year_id',
            'installment_number',
            'amount_paid',
            'payment_method',
            'payment_date',
        ]);

        // Save invoice
        Invoice::create([
            'student_id' => $data['student_id'],
            'academic_year_id' => $data['academic_year_id'],
            'installment_number' => $data['installment_number'],
            'amount_paid' => $data['amount_paid'],
            'payment_method_id' => $data['payment_method'], // config key
            'payment_date' => $data['payment_date'],
        ]);
        

        return redirect()->route('admin.invoices.index')
                         ->with('success', 'Invoice created successfully.');
    }

    public function edit($id)
    {
       
        abort_if(Gate::denies('invoice_edit'), 403);

        $invoice = Invoice::with(['academicYear.batch', 'student'])->findOrFail($id);

        // Block editing if already approved
        if ($invoice->status == 1) {
            abort(403, 'You cannot edit an approved invoice.');
        }

        $batches = Batch::with('academicYears')->get();
        $selectedBatchYear = $invoice->academicYear->batch->id . '-' . $invoice->academic_year_id;

        return view('admin.invoices.edit', compact('invoice', 'batches', 'selectedBatchYear'));
    }


    public function update(Request $request, Invoice $invoice)
    {
        //dd($request->all());
        if ($invoice->student->status !== 'active') {
            return redirect()->back()->with('error', 'Cannot update invoice for inactive student.');
        }
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'batch_year' => 'required', // example: "3-5"
            'installment_number' => 'required|integer',
            'amount_paid' => 'required|numeric',
            'payment_method' => 'required|in:' . implode(',', array_keys(config('status.payment_method'))),
            'payment_date' => 'required|date',
        ]);

        // batch_year ကို split လုပ်
        [$batchId, $yearId] = explode('-', $request->batch_year);

        $invoice->update([
            'student_id'         => $request->student_id,
            'batch_id'           => $batchId,
            'academic_year_id'   => $yearId,
            'installment_number' => $request->installment_number,
            'amount_paid'        => $request->amount_paid,
            'payment_method_id'  => $request->payment_method,
            'payment_date'       => $request->payment_date,
        ]);
       
        return redirect()->route('admin.invoices.index')->with('success', 'Invoice updated successfully.');
    }

    public function show($id)
    {
        abort_if(Gate::denies('invoice_show'), 403);

        $invoice = Invoice::with(['student', 'academicYear', 'academicYear.batch'])->findOrFail($id);
        //dd($invoice);
        
        return view('admin.invoices.show', compact('invoice'));
    }

    public function destroyConfirm($id)
    {
       
        $invoice = Invoice::findOrFail($id);
        return view('admin.invoices.delete', compact('invoice'));
    }

    public function destroy($id)
    {
        abort_if(Gate::denies('invoice_delete'), 403);

        // $invoice = Invoice::findOrFail($id);
        $invoice = Invoice::with('student')->findOrFail($id);
        if ($invoice->student->status !== 'active') {
            return redirect()->back()->with('error', 'Cannot delete invoice for inactive student.');
        }
        $invoice->delete();

        return redirect()->route('admin.invoices.index')->with('success', 'Invoice deleted successfully!');
    }
    
    public function getAcademicYearsWithPlans()
    {
        $academicYears = AcademicYear::with('installmentPlans')->get();

        $data = [];
        foreach ($academicYears as $year) {
            foreach ($year->installmentPlans as $plan) {
                $data[] = [
                    'id' => $year->id . '_' . $plan->id, 
                    'text' => $year->year_number . ' - ' . $plan->name,
                ];
            }
        }

        return response()->json($data);
    }

   public function toggleStatus(Invoice $invoice)
    {
        if ($invoice->status == 1) {
            $invoice->status = 0; // Approve
            $invoice->approved_by = null;
        } else {
            $invoice->status = 1; // Approved
            $invoice->approved_by = Auth::id();
        }

        $invoice->save();

        return redirect()->back()->with('success', 'Invoice status updated successfully.');
    }

    public function approve(Invoice $invoice)
    {
        abort_if(Gate::denies('invoice_approve'), 403);

        if ($invoice->status == 0) { // only pending
            $invoice->status = 1;
            $invoice->approved_by = auth()->id();
            $invoice->save();

            // prevent duplicate cashbook row
            $exists = CashbookTransaction::where('particular', $invoice->id)->first();
            if (!$exists) {
                CashbookTransaction::create([
                    'cashbook_categories_id' => 1,
                    'particular' => $invoice->id,
                    'amount' => $invoice->amount_paid,
                    'date' => $invoice->payment_date ?? now()->format('Y-m-d'),
                ]);
            }
        }

        return redirect()->route('admin.invoices.index')->with('success', 'Invoice approved.');
    }

}