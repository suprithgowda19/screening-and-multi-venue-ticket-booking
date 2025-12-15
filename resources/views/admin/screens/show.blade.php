@extends('layouts.master')

@section('title', 'Screen Details')
@section('page_title', 'Screen Details')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.screens.index') }}">Screens</a>
    </li>
    <li class="breadcrumb-item active">{{ $screen->name }}</li>
@endsection

@section('content')
    <div class="row">

        {{-- Screen Meta --}}
        <div class="col-lg-4 col-md-12 mb-3">
            <div class="card h-100">
                <div class="card-body">

                    <h5 class="fw-bold mb-3">Screen Information</h5>

                    <div class="mb-2">
                        <strong>Screen Name</strong><br>
                        {{ $screen->name }}
                    </div>

                    <div class="mb-2">
                        <strong>Venue</strong><br>
                        {{ $screen->venue->name ?? '—' }}
                    </div>

                    <div class="mb-2">
                        <strong>Capacity</strong><br>
                        {{ $screen->capacity }}
                    </div>

                    <div class="mb-3">
                        <strong>Status</strong><br>
                        <span class="badge {{ $screen->status === 'active' ? 'bg-success' : 'bg-danger' }}">
                            {{ ucfirst($screen->status) }}
                        </span>
                    </div>

                    {{-- Dev-stage: always editable --}}
                    <a href="{{ route('admin.screens.seats.edit', $screen) }}" class="btn btn-primary w-100">
                        Edit Seat Layout
                    </a>

                    <div class="mt-2 text-muted small">
                        Development Mode: Layout editable
                    </div>

                </div>
            </div>
        </div>

        {{-- Seat Layout --}}
        <div class="col-lg-8 col-md-12">
            <div class="card h-100">
                <div class="card-body">

                    <h5 class="fw-bold mb-3">Seat Layout</h5>

                    @if ($seats->isEmpty())
                        <div class="alert alert-warning mb-0">
                            No seat layout defined for this screen.
                        </div>
                    @else
                        <div class="seat-layout">

                            @foreach ($seats as $rowLabel => $rowSeats)
                                <div class="seat-row mb-2">

                                    {{-- Row label --}}
                                    <div class="row-label">
                                        {{ $rowLabel }}
                                    </div>

                                    {{-- Seats --}}
                                    <div class="seat-row-inline">
                                        @foreach ($rowSeats as $seat)
                                            <div class="seat-box
                        seat-{{ $seat->type }}
                        {{ $seat->status !== 'active' ? 'seat-inactive' : '' }}"
                                                title="Row {{ $rowLabel }} Seat {{ $seat->seat_number }}">
                                                {{ $seat->seat_number }}
                                            </div>
                                        @endforeach
                                    </div>

                                </div>
                            @endforeach

                        </div>

                    @endif

                </div>
            </div>
        </div>

    </div>
@endsection

@push('css')
    <style>
        /* Layout container */
        /* Layout container */
        .seat-layout {
            width: 100%;
        }

        /* Each row */
        .seat-row {
            display: flex;
            align-items: center;
            width: 100%;
            max-width: 100%;
        }

        /* Row label */
        .row-label {
            width: 18px;
            min-width: 18px;
            text-align: center;
            font-weight: 600;
            font-size: clamp(10px, 2vw, 12px);
            margin-right: 4px;
        }

        /* Seats container */
        .seat-row-inline {
            display: flex;
            flex-wrap: nowrap;
            /* never wrap */
            gap: 2px;
            width: 100%;
            max-width: 720px;
            /* 👈 cap row width on large screens */
        }

        /* Seat box – responsive but bounded */
        .seat-box {
            width: clamp(12px, 3vw, 18px);
            height: clamp(12px, 3vw, 18px);
            font-size: clamp(7px, 2vw, 10px);
            border-radius: 3px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 1;
            line-height: 1;
            user-select: none;
        }

        /* Seat types */
        .seat-regular {
            background: #e3f2fd;
            color: #0d6efd;
        }

        .seat-vip {
            background: #fff3cd;
            color: #856404;
        }

        .seat-blocked {
            background: #f8d7da;
            color: #842029;
        }

        /* Inactive seats */
        .seat-inactive {
            opacity: 0.4;
            text-decoration: line-through;
        }
    </style>
@endpush
