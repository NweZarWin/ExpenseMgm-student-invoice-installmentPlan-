@extends('layouts.admin')

@section('content')
@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card">
    <div class="card-header">
        {{ __('Create') }} Invoice
    </div>

    <div class="card-body">
        <form action="{{ route('admin.invoices.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Batch Dropdown --}}
            <div class="form-group mt-3">
                <label class="required" for="batch_id">Batch</label>
               <select name="batch_id" id="batch_id" class="form-control" required>
                    <option value="">-- Select Batch --</option>
                    @foreach($batches as $batch)
                        <option value="{{ $batch->id }}">{{ $batch->batch_name }}</option>
                    @endforeach
                </select>
            </div>
          
            {{-- Year + Plan Dropdown --}}
            <select name="academic_year_id" id="academic_year_id" class="form-control mt-2" required>
                <option value="">-- Select Year & Plan --</option>
            </select>

            
            {{-- Student Dropdown --}}
            <div class="form-group mt-3">
                <label for="student_id">Student</label>                
                <select name="student_id" id="student_id" class="form-control mt-2" required>
                    <option value="">-- Select Student --</option>
                    @foreach($students as $student)                        
                        <option value="{{ $student->id }}"
                            data-academic-year="{{ $student->academic_year_id }}"
                            data-plan-id="{{ $student->custom_plan }}">
                            {{ $student->student_name }}
                        </option>

                    @endforeach
                </select>

            </div>

            {{-- Installment Number --}}
            <div class="form-group mt-3">
                <label for="installment_number">Installment #</label>
                <input type="number" name="installment_number" id="installment_number" class="form-control" value="" readonly>
            </div>

            {{-- Amount Paid --}}
            <div class="form-group mt-3">
                <label class="required" for="amount_paid">Amount Paid</label>
                <input type="number" name="amount_paid" id="amount_paid"
                       class="form-control {{ $errors->has('amount_paid') ? 'is-invalid' : '' }}" required>
                @error('amount_paid')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            {{-- Payment Method --}}
            <div class="form-group mt-3">
                <label for="payment_method" class="form-label">Payment Method</label>
                <select name="payment_method" id="payment_method" class="form-control">
                    <option value="">-- Select Payment Method --</option>
                    @foreach(config('status.payment_method') as $key => $value)
                        <option value="{{ $key }}" {{ old('payment_method') == $key ? 'selected' : '' }}>
                            {{ $value }}
                        </option>
                    @endforeach
                </select>
                @error('payment_method')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            {{-- Payment Date --}}
            <div class="form-group mt-3">
                <label class="required" for="payment_date">Payment Date</label>
                <input type="date" name="payment_date" id="payment_date"
                       class="form-control {{ $errors->has('payment_date') ? 'is-invalid' : '' }}" required>
                @error('payment_date')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
        
            {{-- Action Buttons --}}
            <div class="form-group mt-4">
                <a href="{{ route('admin.invoices.index') }}" class="btn btn-secondary me-3">{{ __('Cancel') }}</a>

                <button class="btn btn-theme" type="submit">{{ __('Save') }}</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')

<script>
document.addEventListener('DOMContentLoaded', function () {
    const batchSelect = document.getElementById('batch_id');
    const yearPlanSelect = document.getElementById('academic_year_id');
    const studentSelect = document.getElementById('student_id');
    const installmentInput = document.getElementById('installment_number');

    // Preload all academic years with real plan name
    const academicYears = {!! json_encode(
        $academicYears->map(function($year) {
            return [
                'id' => $year->id,                   // academic_year.id
                'batch_id' => $year->batch_id,       // batch id
                'year_number' => $year->year_number, // Year1, Year2...
                'plan_id' => $year->installment_plan_id, 
                'plan_name' => $year->installmentPlan->plan_name ?? 'No Plan', // real name
            ];
        })->toArray()
    ) !!};

    // When Batch changes → populate Year + Plan
    batchSelect.addEventListener('change', function () {
        const batchId = this.value;
        yearPlanSelect.innerHTML = '<option value="">-- Select Year & Plan --</option>';

        if (!batchId) return;

        const filteredYears = academicYears.filter(y => y.batch_id == batchId);
        filteredYears.forEach(y => {
            const opt = document.createElement('option');
            opt.value = y.id; // academic_matchesYearyear.id
            opt.dataset.planName = y.plan_name; // dataset for filtering
            opt.textContent = `${y.year_number} (${y.plan_name})`; // display Year + real Plan name
            yearPlanSelect.appendChild(opt);
        });

        studentSelect.value = '';
        installmentInput.value = '';
    });

    // When Year + Plan changes → filter students
    yearPlanSelect.addEventListener('change', function () {
        const selectedAcademicYear = this.value;
            const selectedPlanId = this.selectedOptions[0]?.dataset.planId;


        Array.from(studentSelect.options).forEach(opt => {
            if (!opt.value) return;
            const matchesYear = opt.dataset.academicYear == selectedAcademicYear;
            const matchesPlan = opt.dataset.planName == selectedPlanId;
            opt.style.display = (matchesYear && matchesPlan) ? '' : 'none';
        });

        studentSelect.value = '';
        installmentInput.value = '';
    });

    // When student changes → fetch next installment
    studentSelect.addEventListener('change', function () {
        const studentId = this.value;
        if (!studentId) {
            installmentInput.value = '';
            return;
        }


        fetch(`/admin/invoices/next-installment/${studentId}`)
            .then(res => res.json())
            .then(data => {
                installmentInput.value = data.next_installment;
            })
            .catch(err => {
                console.error('Error fetching next installment:', err);
                installmentInput.value = '';
            });
    });
});
</script>


