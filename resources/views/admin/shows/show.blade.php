@extends('layouts.master')

@section('title', 'Show Details')
@section('page_title', 'Show Details')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.shows.index') }}">Shows</a>
    </li>
    <li class="breadcrumb-item active">
        {{ $ssa->movie->title }} – Day {{ $ssa->day }}
    </li>
@endsection

@section('content')

<div class="card">
    <div class="card-body">

        {{-- =========================
            Top Info Bar
        ========================= --}}
        <div class="show-meta-bar mb-3">

            <div class="meta-item">
                <span class="meta-label">Movie</span>
                <span class="meta-value">{{ $ssa->movie->title }}</span>
            </div>

            <div class="meta-item">
                <span class="meta-label">Lang</span>
                <span class="meta-value">{{ strtoupper($ssa->movie->language) }}</span>
            </div>

            <div class="meta-item">
                <span class="meta-label">Venue</span>
                <span class="meta-value">{{ $ssa->venue->name }}</span>
            </div>

            <div class="meta-item">
                <span class="meta-label">Screen</span>
                <span class="meta-value">{{ $ssa->screen->name }}</span>
            </div>

            <div class="meta-item">
                <span class="meta-label">Slot</span>
                <span class="meta-value">{{ $ssa->slot->start_time }}</span>
            </div>

            <div class="meta-item">
                <span class="meta-label">Day</span>
                <span class="meta-value">Day {{ $ssa->day }}</span>
            </div>

            <div class="meta-item">
                <span class="meta-label">Status</span>
                <span class="badge {{ $ssa->status === 'active' ? 'bg-success' : 'bg-danger' }}">
                    {{ ucfirst($ssa->status) }}
                </span>
            </div>

        </div>

        {{-- =========================
            Seat Layout
        ========================= --}}
        @if ($seats->isEmpty())
            <div class="alert alert-warning mb-0">
                No seats configured for this screen.
            </div>
        @else
            <div class="seat-layout">

                @foreach ($seats as $rowLabel => $rowSeats)
                    <div class="seat-row">

                        <div class="row-label">
                            {{ $rowLabel }}
                        </div>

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

@endsection

@push('css')
<style>
    /* =========================
       Top Meta Bar
    ========================= */
    .show-meta-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        padding-bottom: 12px;
        border-bottom: 1px solid #e5e7eb;
    }

    .meta-item {
        display: flex;
        flex-direction: column;
        font-size: 13px;
        min-width: 110px;
    }

    .meta-label {
        color: #6b7280;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .03em;
    }

    .meta-value {
        font-weight: 600;
        color: #111827;
    }

    /* =========================
       Seat Layout
    ========================= */
    .seat-layout {
        margin-top: 14px;
        width: 100%;
    }

    .seat-row {
        display: flex;
        align-items: center;
        margin-bottom: 4px;
    }

    .row-label {
        width: 18px;
        min-width: 18px;
        font-size: 12px;
        font-weight: 600;
        text-align: center;
        margin-right: 4px;
    }

    .seat-row-inline {
        display: flex;
        flex-wrap: nowrap;
        gap: 2px;
        width: 100%;
        overflow: hidden;
    }

    .seat-box {
        width: 14px;
        height: 14px;
        font-size: 8px;
        border-radius: 3px;
        display: flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
        user-select: none;
        flex-shrink: 1;
    }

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

    .seat-inactive {
        opacity: 0.4;
        text-decoration: line-through;
    }

    /* Mobile tuning */
    @media (max-width: 576px) {
        .meta-item {
            min-width: 90px;
        }

        .seat-box {
            width: 12px;
            height: 12px;
            font-size: 7px;
        }
    }
</style>
@endpush
