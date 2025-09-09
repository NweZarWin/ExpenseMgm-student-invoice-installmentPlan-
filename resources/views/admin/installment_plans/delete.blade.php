@extends('layouts.admin')

@section('content')
    <div class="card">
        <div class="card-header">
            Delete Installment Plan
        </div>

        <div class="card-body">
            <p>Are you sure you want to delete this plan?</p>

            <ul>
                <li><strong>Plan Name:</strong> {{ $installmentPlan->plan_name }}</li>
                <li><strong>Number of Installments:</strong> {{ $installmentPlan->number_of_installments }}</li>
            </ul>

            <form action="{{ route('installment-plans.destroy', $installmentPlan->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <a href="{{ route('installment-plans.index') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
        </div>
    </div>
@endsection
