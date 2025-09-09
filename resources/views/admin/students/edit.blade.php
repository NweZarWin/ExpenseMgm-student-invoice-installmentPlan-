@extends('layouts.admin')

@section('title', 'Edit Student')

@section('content')
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card">
    <div class="card-header">
        {{ __('Edit Student') }}
    </div>

    <div class="card-body">
        <form action="{{ route('admin.students.update', $student->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Status --}}
            <input type="hidden" name="status" value="{{ $student->status }}">

            {{-- Student Name --}}
            <div class="form-group mt-3">
                <label class="required" for="student_name">Student Name</label>
                <input type="text" name="student_name" id="student_name"
                       class="form-control {{ $errors->has('student_name') ? 'is-invalid' : '' }}"
                       value="{{ old('student_name', $student->student_name) }}" required>
                @error('student_name')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            {{-- Batch --}}
            <div class="form-group mt-3">
                <label for="batch_id">Batch</label>
                <select name="batch_id" id="batch_id"
                        class="form-control {{ $errors->has('batch_id') ? 'is-invalid' : '' }}" required>
                    <option value="">-- Select Batch --</option>
                    @foreach($batches as $batch)
                        <option value="{{ $batch->id }}"
                            {{ old('batch_id', $student->academicYear->batch_id ?? '') == $batch->id ? 'selected' : '' }}>
                            {{ $batch->batch_name }}
                        </option>
                    @endforeach
                </select>
                @error('batch_id')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            {{-- Academic Year --}}
            <div class="form-group mt-3">
                <label for="academic_year_id">Academic Year</label>
                <select name="academic_year_id" id="academic_year_id"
                        class="form-control {{ $errors->has('academic_year_id') ? 'is-invalid' : '' }}" required>
                    <option value="">-- Select Academic Year --</option>
                </select>
                @error('academic_year_id')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            {{-- Phone Number --}}
            <div class="form-group mt-3">
                <label for="phone_number">Phone Number</label>
                <input type="text" name="phone_number" id="phone_number"
                       class="form-control {{ $errors->has('phone_number') ? 'is-invalid' : '' }}"
                       value="{{ old('phone_number', $student->phone_number) }}">
                @error('phone_number')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            {{-- Address --}}
            <div class="form-group mt-3">
                <label for="address">Address</label>
                <textarea name="address" id="address"
                          class="form-control {{ $errors->has('address') ? 'is-invalid' : '' }}">{{ old('address', $student->address) }}</textarea>
                @error('address')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            {{-- Custom Plan Toggle --}}
            <div class="form-check form-switch mb-3">
               <input class="form-check-input" type="checkbox" name="custom_plan_toggle" id="custom_plan_toggle" value="1"
                {{ old('custom_plan_toggle', $student->custom_plan ? 1 : 0) ? 'checked' : '' }}>
                    <label class="form-check-label" for="custom_plan_toggle">
                            Use Customized Installment Plan
                    </label>
            </div>
            <input type="hidden" name="installment_plan_id" value="1" id="installment_plan_hidden">

            {{-- Installment Plan Select --}}
            <div class="mb-3">
                <label for="installment_plan_id" class="form-label">Installment Plan</label>
                <select id="installment_plan_id" name="installment_plan_id" class="form-select"
                            {{ old('custom_plan_toggle', $student->custom_plan ? 1 : 0) ? '' : 'disabled' }}>

                    @foreach($installmentPlans as $plan)
                        <option value="{{ $plan->id }}"
                            {{ $student->custom_plan == $plan->id ? 'selected' : '' }}>
                            {{ $plan->plan_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Payment Method --}}
            <div class="mb-3">
                <label for="payment_method" class="form-label">Payment Method</label>
                <select name="payment_method" id="payment_method" class="form-control">
                    <option value="">-- Select Payment Method --</option>
                    @foreach($paymentMethods as $key => $value)
                            <option value="{{ $key }}"
                                {{ old('payment_method', $paymentMethod) == $key ? 'selected' : '' }}>
                                {{ $value }}
                            </option>
                        @endforeach
                </select>
                @error('payment_method')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            {{-- Action Buttons --}}
            <div class="form-group mt-4">
               
                <a href="{{ route('admin.students.index') }}" class="btn btn-secondary me-3">
                    {{ __('Cancel') }}
                </a>
                 
                 <button class="btn btn-theme" type="submit">
                    {{ __('Update') }}
                </button>
                
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    const batchSelect = document.getElementById('batch_id');
    const academicYearSelect = document.getElementById('academic_year_id');

    // Academic years as JS array: {id, batch_id, year_label}
    const academicYears = @json($academicYearsArray);

    // Preselect values (from old() or edit)
    const preselectedBatchId = parseInt("{{ old('batch_id', $student->academicYear->batch_id ?? '') }}") || null;
    const preselectedYearId  = parseInt("{{ old('academic_year_id', $student->academic_year_id ?? '') }}") || null;

     const toggle = document.getElementById('custom_plan_toggle');
    const planSelect = document.getElementById('installment_plan_id');

    function updateToggle() {
        planSelect.disabled = !toggle.checked;
    }

    toggle.addEventListener('change', updateToggle);
    updateToggle();

    // function filterAcademicYears() {
    function filterAcademicYears(selectedYearId = 0) {
        const batchId = parseInt(batchSelect.value) || 0;

        academicYearSelect.innerHTML = '<option value="">-- Select Academic Year --</option>';

        academicYears
            .filter(y => y.batch_id === batchId)
            .forEach(y => {
                const opt = document.createElement('option');
                opt.value = y.id;
                opt.textContent = y.year_label;
                if (preselectedYearId && preselectedYearId === y.id) {
                    opt.selected = true;
                }
                academicYearSelect.appendChild(opt);
            });
    }

    // Set batch for edit page
    if (preselectedBatchId) {
        batchSelect.value = preselectedBatchId;
        filterAcademicYears(); // populate year options
    }

    batchSelect.addEventListener('change', function() {
        // When user changes batch, clear selected year
        filterAcademicYears();
    });
});
</script>


