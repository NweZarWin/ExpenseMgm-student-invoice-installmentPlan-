@extends('layouts.admin')

@section('title', 'Create Student')


@section('content')


{{-- @php
    $customPlanChecked = old('custom_plan_toggle') ? true : false;
@endphp --}}

{{-- Error display --}}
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
        {{ __('Create Student') }}
    </div>

    <div class="card-body">
        <form action="{{ route('admin.students.store') }}" method="POST">
            @csrf

            {{-- Status --}}
            <input type="hidden" name="status" value="0">
            {{-- <div class="form-group">
                <label class="required" for="status">Status</label>
                <select name="status" id="status" class="form-control {{ $errors->has('status') ? 'is-invalid' : '' }}" required>
                    <option value="">-- Select Status --</option>
                    <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Active</option>
                    <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>Resign</option>
                </select>
                @error('status')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div> --}}

            {{-- Student Name --}}
            <div class="form-group mt-3">
                <label class="required" for="student_name">Student Name</label>
                <input type="text" name="student_name" id="student_name"
                       class="form-control {{ $errors->has('student_name') ? 'is-invalid' : '' }}"
                       value="{{ old('student_name') }}" required>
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
                       value="{{ old('phone_number') }}">
                @error('phone_number')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            {{-- Address --}}
            <div class="form-group mt-3">
                <label for="address">Address</label>
                <textarea name="address" id="address"
                          class="form-control {{ $errors->has('address') ? 'is-invalid' : '' }}">{{ old('address') }}</textarea>
                @error('address')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            {{-- Custom Plan Toggle --}}
            <div class="form-check form-switch mb-3">
                <input class="form-check-input" type="checkbox" id="custom_plan_toggle"
                    name="custom_plan_toggle" value="1"
                    {{ old('custom_plan_toggle', $student->custom_plan ?? false) ? 'checked' : '' }}>
                <label class="form-check-label" for="custom_plan_toggle">
                    Use Customized Installment Plan
                </label>
            </div>

            {{-- Installment Plan Select --}}
            <select id="installment_plan_id" name="installment_plan_id" class="form-select"
                {{ old('custom_plan_toggle', $student->custom_plan ?? false) ? '' : 'disabled' }}>
                <option value="">-- Select Installment Plan --</option>
                @foreach($installmentPlans as $plan)
                    <option value="{{ $plan->id }}"
                        {{ old('installment_plan_id', $student->installment_plan_id ?? '') == $plan->id ? 'selected' : '' }}>
                        {{ $plan->plan_name }}
                    </option>
                @endforeach
            </select>
            
            {{-- payment method --}}
            <div class="mb-3">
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
            
            {{-- Action Buttons --}}
            <div class="form-group mt-4">
                
                <a href="{{ route('admin.students.index') }}" class="btn btn-secondary me-3">
                    {{ __('Cancel') }}
                </a>
                <button class="btn btn-theme" type="submit">
                    {{ __('Save') }}
                </button>
            </div>
        
        </form>
    </div>
</div>
@endsection

@section('scripts')
{{-- JS to enable/disable select based on toggle --}}
<script>
document.getElementById('custom_plan_toggle').addEventListener('change', function() {
    document.getElementById('installment_plan_id').disabled = !this.checked;
});
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const batchSelect = document.getElementById('batch_id');
    const academicYearSelect = document.getElementById('academic_year_id');

    const academicYears = @json($academicYearsArray);

    // ✅ Edit page မှာ သုံးမယ့် preselected values
    const preselectedBatchId = Number("{{ old('batch_id', $student->academicYear->batch_id ?? 0) }}");
    const preselectedYearId  = Number("{{ old('academic_year_id', $student->academic_year_id ?? 0) }}");

    function filterAcademicYears(selectedYearId = 0) {
        const batchId = Number(batchSelect.value) || 0;
        academicYearSelect.innerHTML = '<option value="">-- Select Academic Year --</option>';

        academicYears
            .filter(y => y.batch_id === batchId)
            .forEach(y => {
                const opt = document.createElement('option');
                opt.value = y.id;
                opt.textContent = y.year_label;
                if (selectedYearId && selectedYearId === y.id) {
                    opt.selected = true;
                }
                academicYearSelect.appendChild(opt);
            });
    }

   
    if (preselectedBatchId) {
        batchSelect.value = preselectedBatchId;
        filterAcademicYears(preselectedYearId);
    }

   
    batchSelect.addEventListener('change', () => filterAcademicYears());
});
</script>


@endsection