@extends('layouts.admin')

@section('content')
<div class="container">
    <h1 class="mb-4">Invoices</h1>   
    <div class="card mb-3">
        <div class="card-body p-lg-4 p-3 d-flex justify-content-end">
            <div>
                @can('invoice_create')
                @if(!empty($studentId))                   
                    <a href="{{ route('admin.invoices.create', ['student_id' => $studentId]) }}" class="btn btn-theme">
                        Create New Invoice
                    </a>
                @else
                    <a href="{{ route('admin.invoices.create') }}" class="btn btn-primary">
                        Create New Invoice
                    </a>
                @endif
                @endcan
            </div>
        </div>
    </div>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="p-lg-4 p-3">
            <div class="table-responsive">
                @if($invoices->count())
                <table class="table table-striped border-top">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Student</th>
                            <th>Academic Year</th>
                            <th>Installment #</th>
                            <th>Amount Paid</th>                        
                            <th>Payment Method</th>
                            <th>Payment Date</th>
                            <th>Status</th>
                            <th>Approved_by</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoices as $invoice)
                            <tr>
                                <td>{{ $invoice->id }}</td>
                                <td>{{ $invoice->student->student_name ?? 'N/A' }}</td>
                                <td>{{ $invoice->academicYear->year_number ?? 'N/A' }}</td>
                                <td>{{ $invoice->installment_number }}</td>
                                <td>{{ number_format($invoice->amount_paid) }}</td>
                                <td>{{ config('status.payment_method')[$invoice->payment_method_id] ?? 'N/A' }}</td>
                                <td>{{ \Carbon\Carbon::parse($invoice->payment_date)->format('Y-m-d') }}</td>
                                <td>                                    
                                    @if($invoice->status)
                                        <!-- Already approved → disabled button -->
                                        <button type="button" class="btn btn-sm btn-success not-allowed" disabled>
                                            Approved
                                        </button>
                                    @else
                                        <!-- Not approved yet → show popup -->
                                        <button type="button" class="btn btn-sm btn-warning"
                                                onclick="showApprovePopup({{ $invoice->id }})">
                                            Approve
                                        </button>
                                    @endif
                                </td>
                                <td class="text-center"> {{ $invoice->approvedByUser?->name ?? '-' }}</td>
                                <td>
                                    @can('invoice_show')
                                    <a href="{{ route('admin.invoices.show', $invoice->id) }}" 
                                    class="me-2" 
                                    data-bs-toggle="tooltip" 
                                    data-bs-placement="top" 
                                    title="View">
                                    <i class="bx bx-show"></i> 
                                    </a>
                                    @endcan
                                    @if($invoice->status == 0)
                                        @can('invoice_edit')
                                        <a href="{{ route('admin.invoices.edit', ['invoice' => $invoice->id, 'student_id' => $invoice->student_id]) }}" 
                                        class="me-2" 
                                        data-bs-toggle="tooltip" 
                                        data-bs-placement="top" 
                                        title="Edit">
                                        <i class="bx bx-edit-alt"></i>
                                        </a>
                                        @endcan

                                        @can('invoice_delete')
                                        <form action="{{ route('admin.invoices.destroy', $invoice->id) }}" method="POST" 
                                        class="delete-form d-inline-block" ;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                class="btn btn-xs p-0" 
                                                data-bs-toggle="tooltip" 
                                                data-bs-placement="top" 
                                                title="Delete" 
                                                style="border:none; background:none;">
                                                <i class="bx bx-trash icon-color"></i>
                                            </button>
                                            </form>
                                        @endcan
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
              
                <div class="mt-4 d-flex justify-content-center">
                    {{ $invoices->links('pagination::bootstrap-5') }}
                </div>
                @else
                    <p class="text-center fst-italic">No invoices found.</p>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Enable Bootstrap 5 tooltips --}}
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>

    function showApprovePopup(invoiceId, statusText) {
    var modal = new bootstrap.Modal(document.getElementById('approveModal'));
    var form = document.getElementById('approveForm');
    form.action = '/admin/invoices/' + invoiceId + '/approve'; // POST route
    modal.show();
}
</script>

<script>
function showApprovePopup(invoiceId) {
    Swal.fire({
        title: 'Confirm Status Change',                 
        text: 'Are you sure you want to Approve?',       
        icon: 'warning',                                
        showCancelButton: true,                         
        confirmButtonColor: '#6f42c1',               
        cancelButtonColor: '#6c757d',                
        confirmButtonText: 'Confirm',                 
        cancelButtonText: 'Cancel'                    
    }).then((result) => {
        if (result.isConfirmed) {                        
            // ✅ Integrate backend logic here
            const form = document.createElement('form'); // Create a form dynamically
            form.method = 'POST';
            form.action = `/admin/invoices/${invoiceId}/approve`; // Route to approve invoice

            // CSRF token
            const csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = '{{ csrf_token() }}';
            form.appendChild(csrf);

            document.body.appendChild(form);
            form.submit();                               
        }
    });
}
</script>

@endsection
@endsection


