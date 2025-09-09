@extends('layouts.admin')

@section('content')
<div class="container">

    {{-- Add New Installment Plan Button --}}
    {{-- @can('installment_plan_create') --}}
    <div class="card mb-3">
        <div class="card-body p-lg-4 p-3 d-flex justify-content-end">
            <div>
                <a class="btn btn-theme" href="{{ route('admin.installment-plans.create') }}">
                    Create New Plan
                </a>
            </div>
        </div>
    </div>
    {{-- @endcan --}}


    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Installment Plans Table --}}
    <div class="card">
        <h5 class="card-header fw-bold">Installment Plans</h5>
        <div class="p-lg-4 p-3">
            <div class="card-datatable table-responsive pt-0 w-100">
                @if($plans->count())
                    <table class="table datatable table-striped border-top">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Plan Name</th>
                                <th>Number of Installments</th>
                                {{-- <th>Created At</th> --}}
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @foreach($plans as $index => $plan)
                                <tr data-entry-id="{{ $plan->id }}">
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $plan->plan_name }}</td>
                                    <td>{{ $plan->number_of_installments }}</td>
                                  
                                    {{-- <td>{{ $plan->created_at ? $plan->created_at->format('Y-m-d') : '-' }}</td> --}}

                                    <td>
                                        {{-- Edit --}}
                                        {{-- @can('installment_plan_edit') --}}

                                        <a href="{{ route('admin.installment-plans.edit', $plan->id) }}" 
                                           class="me-2" 
                                           data-bs-toggle="tooltip" 
                                           data-bs-placement="top" 
                                           title="Edit">
                                           <i class="bx bx-edit-alt"></i>
                                        </a>
                                        {{-- @endcan --}}

                                        {{-- Delete --}}
                                        {{-- @can('installment_plan_delete') --}}
                                        <form action="{{ route('admin.installment-plans.destroy', $plan->id) }}" 
                                              method="POST" 
                                              class="delete-form d-inline-block" 
                                             ;">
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
                                        {{-- @endcan --}}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-center fst-italic">No installment plans found.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
