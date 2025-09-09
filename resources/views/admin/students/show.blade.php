@extends('layouts.admin')

@section('content')
<div class="container my-5">
    <div class="card p-4" style="max-width:600px; margin:auto; border:1px solid #ccc;">
        <div class="card-header text-center">
            <h3>Student Details</h3>
        </div>

        <div class="card-body">
            <table class="table table-borderless mb-0">
                <tr>
                    <th>ID:</th>
                    <td>{{ $student->id }}</td>
                </tr>
                <tr>
                    <th>Name:</th>
                    <td>{{ $student->student_name ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Address:</th>
                    <td>{{ $student->address ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Batch:</th>
                    <td>{{ $student->academicYear->batch->batch_name ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Academic Year:</th>
                    <td>{{ $student->academicYear->year_number ?? 'N/A' }}</td>
                </tr>
                <tr>
                <th>Installment Plan:</th>
                    {{-- <td>{{ $student->installmentPlan->plan_name ?? 'N/A' }}</td> --}}
                    <td>{{ $student->academicYear?->installmentPlan?->plan_name ?? 'N/A' }}</td>

                </tr>

                <tr>
                    <th>Payment Method:</th>
                    <td>{{ $paymentMethod }}</td>
                </tr>

                <tr>
                    <th>Amount</th>
                    <td>{{ $amount }}</td>
                </tr>
                <tr>
                    
                    <th>Created At:</th>
                    <td>{{ $student->created_at ? $student->created_at->format('d M Y') : '' }}</td>
                </tr>
                <tr>
                    <th>Updated At:</th>
                    <td>{{ $student->updated_at ? $student->updated_at->format('d M Y') : '' }}</td>
                </tr>
            </table>
        </div>

        <div class="card-footer text-center">
               <a href="{{ route('admin.students.index') }}" class="btn btn-secondary">Back to Students</a>

        </div>
    </div>
</div>
</div>

@endsection

