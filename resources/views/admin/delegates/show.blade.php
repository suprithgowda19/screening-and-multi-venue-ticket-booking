@extends('layouts.master')

@section('title', 'Delegate Details')
@section('page_title', 'Delegate Details')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.delegates.index') }}">Delegates</a>
    </li>
    <li class="breadcrumb-item active">View</li>
@endsection

@section('content')

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Delegate Information</h5>
    </div>

    <div class="card-body">
        <div class="row g-3">

            <div class="col-md-4">
                <strong>Form No</strong>
                <p>{{ $delegate->form_no }}</p>
            </div>

            <div class="col-md-4">
                <strong>Name</strong>
                <p>{{ $delegate->firstname }} {{ $delegate->lastname }}</p>
            </div>

            <div class="col-md-4">
                <strong>Category</strong>
                <p>{{ $delegate->category }}</p>
            </div>

            <div class="col-md-4">
                <strong>Email</strong>
                <p>{{ $delegate->email ?? '—' }}</p>
            </div>

            <div class="col-md-4">
                <strong>Phone</strong>
                <p>{{ $delegate->phone }}</p>
            </div>

            <div class="col-md-4">
                <strong>Date of Birth</strong>
                <p>{{ optional($delegate->dob)->format('d M Y') ?? '—' }}</p>
            </div>

            <div class="col-md-4">
                <strong>Payment Status</strong>
                <p>{{ ucfirst($delegate->payment) }}</p>
            </div>

            <div class="col-md-4">
                <strong>Amount</strong>
                <p>₹ {{ number_format($delegate->amount, 2) }}</p>
            </div>

            <div class="col-md-4">
                <strong>Payment Method</strong>
                <p>{{ $delegate->pay_method ?? '—' }}</p>
            </div>

            <div class="col-md-12">
                <strong>Address</strong>
                <p>
                    {{ $delegate->address }},
                    {{ $delegate->city }},
                    {{ $delegate->pincode }},
                    {{ $delegate->country }}
                </p>
            </div>

        </div>
    </div>

    <div class="card-footer text-end">
        <a href="{{ route('admin.delegates.index') }}" class="btn btn-light">
            Back
        </a>
    </div>
</div>

@endsection
