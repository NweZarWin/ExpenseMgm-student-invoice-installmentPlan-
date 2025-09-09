@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>Edit Installment Plan</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.installment-plans.update', $installmentPlan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="plan_name" class="form-label">Plan Name</label>
            <input type="text" name="plan_name" class="form-control" id="plan_name" value="{{ old('plan_name', $installmentPlan->plan_name) }}" required>
        </div>

        <div class="mb-3">
            <label for="number_of_installments" class="form-label">Number of Installments</label>
            <input type="number" name="number_of_installments" class="form-control" id="number_of_installments" value="{{ old('number_of_installments', $installmentPlan->number_of_installments) }}" required min="1">
        </div>

        
        <a href="{{ route('admin.installment-plans.index') }}" class="btn btn-secondary">Cancel</a>
        <button type="submit" class="btn btn-primary">Update Plan</button>
    </form>
</div>
@endsection
