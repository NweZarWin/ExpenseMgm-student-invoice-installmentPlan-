@extends('layouts.admin')

@section('content')



<div class="container">

    {{-- Add New Student Button --}}
    {{-- @can('student_create') --}}
    <div class="card mb-3">
        <div class="card-body p-lg-4 p-3 d-flex justify-content-end">
            <div>
                <a class="btn btn-theme" href="{{ route('admin.students.create') }}">
                    Add New Student
                </a>
            </div>
        </div>
    </div>
    {{-- @endcan --}}

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <h5 class="card-header fw-bold">Students List</h5>
        <div class="p-lg-4 p-3">
            <div class="card-datatable table-responsive pt-0 w-100">
                @if($students->count())
                    <table class="table datatable table-striped border-top">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Student Name</th>
                                <th>Batch</th>
                                <th>Academic Year ID</th>
                                <th>Custom Plan</th>
                                <th>Phone Number</th>
                                <th>Address</th>
                                <th>Status</th>
                                <th>Resign Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @foreach($students as $student)
                                <tr data-entry-id="{{ $student->id }}">
                                    <td>{{ $student->id }}</td>
                                    <td>{{ $student->student_name }}</td>
                                    <td>{{ $student->academicYear->batch->batch_name ?? 'N/A' }}</td>
                                    <td>{{ $student->academicYear?->year_number ?? 'N/A' }}</td>
                                    <td>{{ $student->customPlan->plan_name ?? '-' }}</td>
                                    <td>{{ $student->phone_number }}</td>
                                    <td>{{ $student->address }}</td>
                                    <td>
                                        @if($student->isActive())
                                            <button class="btn btn-sm btn-success" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#statusModal" 
                                                    data-student-id="{{ $student->id }}" 
                                                    data-student-name="{{ $student->student_name }}"
                                                    data-student-status="{{ $student->status }}"
                                                    data-student-resign-date="{{ $student->resign_date?->format('Y-m-d') ?? '' }}">
                                                Active
                                            </button>
                                        @else
                                            <button class="btn btn-sm btn-primary" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#statusModal" 
                                                    data-student-id="{{ $student->id }}" 
                                                    data-student-name="{{ $student->student_name }}"
                                                    data-student-status="{{ $student->status }}"
                                                    data-student-resign-date="{{ $student->resign_date?->format('Y-m-d') ?? '' }}">
                                                Resign
                                            </button>
                                        @endif
                                    </td>
                                    <td>{{ $student->resign_date ? $student->resign_date->format('Y-m-d') : '-' }}</td>
                                    <td>
                                        @can('student_show')
                                        <a href="{{ route('admin.students.show', $student->id) }}"  title="View">
                                           <i class="bx bx-show"></i>
                                        </a>
                                        @endcan
                                        
                                        @can('student_edit')
                                        <a href="{{ route('admin.students.edit', $student->id) }}" title="Edit"
                                           class="me-2" 
                                           data-bs-toggle="tooltip" 
                                           data-bs-placement="top" 
                                           title="Edit">
                                           <i class="bx bx-edit-alt"></i>
                                        </a>
                                        @endcan

                                    {{-- Invoice link or create link --}}
                                    @if($student->invoices_count > 0)
                                        <a href="{{ route('admin.invoices.index', ['student_id' => $student->id]) }}" title="Invoice" 
                                        class="me-2" 
                                        data-bs-toggle="tooltip" 
                                        data-bs-placement="top" 
                                        title="View Invoices">
                                        <i class="bx bx-receipt"></i>
                                        </a>
                                    @else
                                        <a href="{{ route('admin.invoices.create', ['student_id' => $student->id]) }}" 
                                        class="me-2" 
                                        data-bs-toggle="tooltip" 
                                        data-bs-plac_ement="top" 
                                        title="Create Invoice">
                                        <i class="bx bx-plus-circle"></i>
                                        </a>
                                    @endif
                                                                              
                                    @can('student_delete')
                                    @if($student->invoices_count == 0)
                                    <form action="{{ route('admin.students.destroy', $student->id) }}" method="POST" 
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
                                    @endif
                                    @endcan
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    
                    <!-- Status Modal -->
                    <div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <form method="POST" action="{{ route('admin.students.updateStatus') }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="student_id" id="modal_student_id" value="">

                            <div class="modal-content">
                                <div class="modal-header">
                                <h5 class="modal-title" id="statusModalLabel">Update Status for <span id="modal_student_name"></span></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">
                                <div class="mb-3">
                                    <label for="modal_status">Status</label>
                                    <select name="status" id="modal_status" class="form-select" required>
                                    <option value="0">Active</option>
                                    <option value="1">Resign</option>
                                    </select>
                                </div>

                                <div class="mb-3" id="resign_date_container" style="display:none;">
                                    <label for="modal_resign_date">Resign Date</label>
                                    <input type="date" name="resign_date" id="modal_resign_date" class="form-control">
                                </div>
                                </div>

                                <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary">Save</button>
                                </div>
                            </div>

                        </form>
                    </div>
                    </div>
                    <div class="mt-5">
                        {{ $students->appends(request()->input())->links('pagination::bootstrap-5') }}
                    </div>
                @else
                    <p class="text-center fst-italic">No students found.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
<script>
    document.addEventListener('DOMContentLoaded', function () {
    var statusModal = document.getElementById('statusModal');

    statusModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;

        var studentId = button.getAttribute('data-student-id');
        var studentName = button.getAttribute('data-student-name');
        var studentStatus = button.getAttribute('data-student-status'); // '0' or '1'
        var resignDateValue = button.getAttribute('data-student-resign-date'); // now defined

        document.getElementById('modal_student_id').value = studentId;
        document.getElementById('modal_student_name').textContent = studentName;

        var statusSelect = document.getElementById('modal_status');
        var resignContainer = document.getElementById('resign_date_container');
        var resignDateInput = document.getElementById('modal_resign_date');

        statusSelect.value = studentStatus;

        if(studentStatus === '1'){ // '1' = Resign
            resignContainer.style.display = 'block';
            resignDateInput.required = true;
            resignDateInput.value = resignDateValue || '';
        } else {
            resignContainer.style.display = 'none';
            resignDateInput.required = false;
            resignDateInput.value = '';
        }
    });

    document.getElementById('modal_status').addEventListener('change', function () {
        var resignContainer = document.getElementById('resign_date_container');
        var resignDateInput = document.getElementById('modal_resign_date');

        if(this.value === '1'){ // '1' = Resign
            resignContainer.style.display = 'block';
            resignDateInput.required = true;
        } else {
            resignContainer.style.display = 'none';
            resignDateInput.required = false;
            resignDateInput.value = '';
        }
    });
});

</script>
