@extends('layouts.master')

@section('title', 'Create Seat Layout')
@section('page_title', 'Create Seat Layout')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.screens.index') }}">Screens</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.screens.show', $screen) }}">{{ $screen->name }}</a></li>
    <li class="breadcrumb-item active">Create Seat Layout</li>
@endsection

@section('content')
<div class="card">
    <div class="card-body">

        <form method="POST" action="{{ route('admin.screens.seats.store', $screen) }}">
            @csrf

            {{-- GLOBAL ERROR (duplicate rows etc.) --}}
            @if ($errors->has('rows'))
                <div class="alert alert-danger">
                    {{ $errors->first('rows') }}
                </div>
            @endif

            <div id="rows-wrapper">
                @php $index = 0; @endphp
                <div class="row mb-3 seat-row">

                    <div class="col-md-2">
                        <label class="form-label">Row</label>
                        <input type="text"
                               name="rows[{{ $index }}][row_label]"
                               class="form-control @error("rows.$index.row_label") is-invalid @enderror"
                               value="{{ old("rows.$index.row_label", 'A') }}"
                               required>
                        @error("rows.$index.row_label")
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Seat Count</label>
                        <input type="number"
                               name="rows[{{ $index }}][seat_count]"
                               class="form-control @error("rows.$index.seat_count") is-invalid @enderror"
                               value="{{ old("rows.$index.seat_count") }}"
                               min="1" max="50"
                               required>
                        @error("rows.$index.seat_count")
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Seat Type</label>
                        <select name="rows[{{ $index }}][type]"
                                class="form-control @error("rows.$index.type") is-invalid @enderror"
                                required>
                            <option value="">Select</option>
                            <option value="regular" {{ old("rows.$index.type") === 'regular' ? 'selected' : '' }}>Regular</option>
                            <option value="vip" {{ old("rows.$index.type") === 'vip' ? 'selected' : '' }}>VIP</option>
                            <option value="blocked" {{ old("rows.$index.type") === 'blocked' ? 'selected' : '' }}>Blocked</option>
                        </select>
                        @error("rows.$index.type")
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3 d-flex align-items-end gap-2">
                        <button type="button" class="btn btn-success btn-sm" onclick="addRow()">+</button>
                        <button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">Remove</button>
                    </div>

                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Save Seat Layout</button>
                <a href="{{ route('admin.screens.show', $screen) }}" class="btn btn-secondary">Cancel</a>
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
        row.className = 'row mb-3 seat-row';

        row.innerHTML = `
            <div class="col-md-2">
                <input type="text" name="rows[${rowIndex}][row_label]" class="form-control" required>
            </div>
            <div class="col-md-3">
                <input type="number" name="rows[${rowIndex}][seat_count]" class="form-control" min="1" max="50" required>
            </div>
            <div class="col-md-3">
                <select name="rows[${rowIndex}][type]" class="form-control" required>
                    <option value="">Select</option>
                    <option value="regular">Regular</option>
                    <option value="vip">VIP</option>
                    <option value="blocked">Blocked</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="button" class="btn btn-success btn-sm" onclick="addRow()">+</button>
                <button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">Remove</button>
            </div>
        `;

        wrapper.appendChild(row);
        rowIndex++;
    }

    function removeRow(btn) {
        btn.closest('.seat-row').remove();
    }
</script>
@endpush
