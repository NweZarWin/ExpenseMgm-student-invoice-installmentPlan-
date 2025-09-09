@extends('layouts.admin')

@section('content')
<div class="container my-5">
    <div class="card p-4" style="max-width:600px; margin:auto; border:1px solid #ccc;">
        <div class="card-header text-center">
            <h3>Payment Voucher</h3>
        </div>

        <div class="card-body">
            <table class="table table-borderless">
                <tr>
                    <th>ID:</th>
                    <td>{{ $invoice->id }}</td>
                </tr>
                <tr>
                    <th>Student:</th>
                    <td>{{ $invoice->student->student_name ?? 'N/A'}}</td>
                </tr>
                <tr>
                    <th>Batch:</th>
                    <td>{{ $invoice->academicYear->batch->batch_name ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Academic Year:</th>
                    <td>{{ $invoice->academicYear->year_number ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Installment #:</th>
                    <td>{{ $invoice->installment_number }}</td>
                </tr>
                <tr>
                    <th>Amount Paid:</th>
                    <td>{{ number_format($invoice->amount_paid) }}</td>
                </tr>                
                <tr>
                    <th>Payment Method:</th>
                    <td>{{ config('status.payment_method')[$invoice->payment_method_id] ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Payment Date:</th>
                    <td>{{ \Carbon\Carbon::parse($invoice->payment_date)->format('d-m-Y') }}</td>
                </tr>
            </table>
        </div>

        <div class="card-footer text-center">
            <small>Thank you for your payment!</small>
        </div>
    </div>
    <div class="card-footer text-center">
        <a href="{{ route('admin.invoices.index') }}" class="btn btn-secondary">Back to Students</a>

    </div>
</div>
@endsection
