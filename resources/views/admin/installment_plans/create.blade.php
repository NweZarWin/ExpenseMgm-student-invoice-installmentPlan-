@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>Create Installment Plan</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Whoops!</strong> There were some problems with your input.<br><br>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.installment-plans.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="plan_name" class="form-label">Plan Name</label>
            <input type="text" name="plan_name" class="form-control" value="{{ old('plan_name') }}" required>
        </div>

        <div class="mb-3">
            <label for="number_of_installments" class="form-label">Number of Installments</label>
            <input type="number" name="number_of_installments" class="form-control" value="{{ old('number_of_installments') }}" min="1" required>
        </div>

        <a href="{{ route('admin.installment-plans.index') }}" class="btn btn-secondary">Back</a>
        <button type="submit" class="btn btn-primary">Create</button>
    </form>
</div>
@endsection
