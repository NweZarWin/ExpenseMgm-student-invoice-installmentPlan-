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
        {{ __('Edit') }} Invoice
    </div>

    <div class="card-body">
        <form action="{{ route('admin.invoices.update', $invoice->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

           {{-- --batch with year-- --}}
           <select id="batch_year" name="batch_year" class="form-control" required>
                <option value="">-- Select Batch --</option>
                @foreach($batches as $batch)
                    @foreach($batch->academicYears as $year)
                        <option value="{{ $batch->id }}-{{ $year->id }}"
                            {{ old('batch_year', $selectedBatchYear) == ($batch->id . '-' . $year->id) ? 'selected' : '' }}>
                            {{ $batch->batch_name }} - {{ $year->year_number }}
                        </option>
                    @endforeach
                @endforeach
            </select>

            {{-- hidden inputs --}}
            <input type="hidden" name="batch_id" id="batch_id" value="{{ old('batch_id', $invoice->academicYear->batch->id) }}">
            <input type="hidden" name="academic_year_id" id="academic_year_id" value="{{ old('academic_year_id', $invoice->academic_year_id) }}">


            {{-- Student Dropdown --}}
            <div class="form-group mt-3">
                <label class="required" for="student_id">Student</label>
                <select name="student_id" id="student_id" class="form-control {{ $errors->has('student_id') ? 'is-invalid' : '' }}" required>
                    <option value="">-- Select Student --</option>
                    @if($invoice->student)
                        <option value="{{ $invoice->student->id }}" selected>
                            {{ $invoice->student->student_name }}
                        </option>
                    @endif
                </select>
                @error('student_id')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            {{-- Installment Number --}}
            <div class="form-group mt-3">
                <label class="required" for="installment_number">Installment #</label>
                <input type="number" name="installment_number" id="installment_number"
                       class="form-control {{ $errors->has('installment_number') ? 'is-invalid' : '' }}"
                       value="{{ old('installment_number', $invoice->installment_number) }}" required readonly>
                @error('installment_number')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            {{-- Amount Paid --}}
            <div class="form-group mt-3">
                <label class="required" for="amount_paid">Amount Paid</label>
                <input type="number" name="amount_paid" id="amount_paid"
                       class="form-control {{ $errors->has('amount_paid') ? 'is-invalid' : '' }}"
                       value="{{ old('amount_paid', $invoice->amount_paid) }}" required>
                @error('amount_paid')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            {{-- Payment Method --}}
            <div class="form-group mt-3">
                <label for="payment_method" class="form-label">Payment Method</label>
                <select name="payment_method" id="payment_method" class="form-control" required>
                    <option value="">-- Select Payment Method --</option>
                    @foreach(config('status.payment_method') as $key => $value)
                        <option value="{{ $key }}" 
                            {{ old('payment_method', $invoice->payment_method_id) == $key ? 'selected' : '' }}>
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
                       class="form-control {{ $errors->has('payment_date') ? 'is-invalid' : '' }}"
                       value="{{ old('payment_date', $invoice->payment_date->format('Y-m-d')) }}" required>
                @error('payment_date')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            {{-- Action Buttons --}}
            <div class="form-group mt-4">
                <a href="{{ route('admin.invoices.index') }}" class="btn btn-secondary me-3">{{ __('Cancel') }}</a>
                <button class="btn btn-theme" type="submit">{{ __('Update') }}</button>

            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const batchYearDropdown = document.getElementById('batch_year');
    const batchField = document.getElementById('batch_id');
    const yearField = document.getElementById('academic_year_id');

    const setHiddenFields = () => {
        if (!batchYearDropdown.value) {
            batchField.value = '';
            yearField.value = '';
            return;
        }
        const [batchId, yearId] = batchYearDropdown.value.split('-');
        batchField.value = batchId;
        yearField.value = yearId;
    }

    
    batchYearDropdown.addEventListener('change', setHiddenFields);

    setHiddenFields();
});
</script>


@endsection
