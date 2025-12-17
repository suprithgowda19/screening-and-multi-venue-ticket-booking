@extends('layouts.master')

@section('title', 'Delegates')
@section('page_title', 'Delegates')

@section('breadcrumb')
    <li class="breadcrumb-item">Delegates</li>
@endsection

@push('css')
<link rel="stylesheet" href="{{ asset('assets/css/vendors/datatables.css') }}">
<style>
    .badge-paid { background: #4caf50; }
    .badge-pending { background: #f59e0b; }
    .badge-failed { background: #ef4444; }
</style>
@endpush

@section('content')

<div class="table-responsive">
    <table class="display" id="data-source-1" style="width:100%">
        <thead>
            <tr>
                <th>#</th>
                <th>Form No</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Category</th>
                <th>Payment</th>
                <th>Amount</th>
                <th>Date</th>
                <th class="text-center">Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($delegates as $index => $delegate)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $delegate->form_no }}</td>
                    <td>{{ $delegate->firstname }} {{ $delegate->lastname }}</td>
                    <td>{{ $delegate->phone }}</td>
                    <td>{{ $delegate->category }}</td>
                    <td>
                        <span class="badge 
                            {{ $delegate->payment === 'completed' ? 'badge-paid' : 
                               ($delegate->payment === 'failed' ? 'badge-failed' : 'badge-pending') }}">
                            {{ ucfirst($delegate->payment) }}
                        </span>
                    </td>
                    <td>₹ {{ number_format($delegate->amount, 2) }}</td>
                    <td>{{ $delegate->created_at->format('d M Y') }}</td>

                    <td class="text-center">
                        <a href="{{ route('admin.delegates.show', $delegate->id) }}"
                           class="btn btn-info btn-sm text-white">
                            View
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection

@push('scripts')
<script src="{{ asset('assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/js/datatable/datatables/datatable.custom.js') }}"></script>
<script>
    feather.replace();
</script>
@endpush
