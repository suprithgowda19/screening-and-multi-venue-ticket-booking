@extends('layouts.master')

@section('title', 'Edit Seat Layout')
@section('page_title', 'Edit Seat Layout')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.screens.index') }}">Screens</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('admin.screens.show', $screen) }}">{{ $screen->name }}</a>
    </li>
    <li class="breadcrumb-item active">Edit Seat Layout</li>
@endsection

@section('content')
<div class="card">
    <div class="card-body">

        <form method="POST" action="{{ route('admin.screens.seats.update', $screen) }}">
            @csrf
            @method('PUT')

            {{-- Header --}}
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Seat Rows</h5>

                <button type="button"
                        class="btn btn-sm btn-success"
                        onclick="addRow()">
                    + Add Row
                </button>
            </div>

            {{-- Validation errors --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Rows --}}
            <div id="rows-wrapper">

                @foreach($seats as $rowLabel => $rowSeats)
                    <div class="row mb-3 seat-row">
                        <div class="col-md-2">
                            <label class="form-label">Row</label>
                            <input type="text"
                                   name="rows[{{ $loop->index }}][row_label]"
                                   class="form-control"
                                   value="{{ $rowLabel }}"
                                   required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Seat Count</label>
                            <input type="number"
                                   name="rows[{{ $loop->index }}][seat_count]"
                                   class="form-control"
                                   value="{{ $rowSeats->count() }}"
                                   min="1" max="50"
                                   required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Seat Type</label>
                            <select name="rows[{{ $loop->index }}][type]"
                                    class="form-control"
                                    required>
                                <option value="regular" {{ $rowSeats->first()->type === 'regular' ? 'selected' : '' }}>
                                    Regular
                                </option>
                                <option value="vip" {{ $rowSeats->first()->type === 'vip' ? 'selected' : '' }}>
                                    VIP
                                </option>
                                <option value="blocked" {{ $rowSeats->first()->type === 'blocked' ? 'selected' : '' }}>
                                    Blocked
                                </option>
                            </select>
                        </div>

                        <div class="col-md-2 d-flex align-items-end">
                            <button type="button"
                                    class="btn btn-danger btn-sm"
                                    onclick="removeRow(this)">
                                Remove
                            </button>
                        </div>
                    </div>
                @endforeach

            </div>

            {{-- Actions --}}
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    Update Seat Layout
                </button>

                <a href="{{ route('admin.screens.show', $screen) }}"
                   class="btn btn-secondary">
                    Cancel
                </a>
            </div>

        </form>

    </div>
</div>
@endsection

@push('scripts')
<script>
    let rowIndex = document.querySelectorAll('.seat-row').length;

    function addRow() {
        const wrapper = document.getElementById('rows-wrapper');

        const row = document.createElement('div');
        row.classList.add('row', 'mb-3', 'seat-row');

        row.innerHTML = `
            <div class="col-md-2">
                <label class="form-label">Row</label>
                <input type="text"
                       name="rows[${rowIndex}][row_label]"
                       class="form-control"
                       required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Seat Count</label>
                <input type="number"
                       name="rows[${rowIndex}][seat_count]"
                       class="form-control"
                       min="1" max="50"
                       required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Seat Type</label>
                <select name="rows[${rowIndex}][type]"
                        class="form-control"
                        required>
                    <option value="regular">Regular</option>
                    <option value="vip">VIP</option>
                    <option value="blocked">Blocked</option>
                </select>
            </div>

            <div class="col-md-2 d-flex align-items-end">
                <button type="button"
                        class="btn btn-danger btn-sm"
                        onclick="removeRow(this)">
                    Remove
                </button>
            </div>
        `;

        wrapper.appendChild(row);
        rowIndex++;
    }

    function removeRow(button) {
        button.closest('.seat-row').remove();
    }
</script>
@endpush
