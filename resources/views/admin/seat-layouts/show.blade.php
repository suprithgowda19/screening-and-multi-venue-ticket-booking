@extends('layouts.master')

@section('title', 'Seat Layout')
@section('page_title', 'Seat Layout Editor')

@push('css')
    <style>
        /* ===============================
           SEAT LAYOUT CONTAINER
        =============================== */

        .seat-layout {
            overflow-x: auto;
            padding-bottom: 8px;
        }

        .seat-row {
            display: grid;
            grid-template-columns: 28px 1fr;
            align-items: center;
            margin-bottom: 8px;
            min-width: max-content;
        }

        .row-label {
            font-weight: 600;
            font-size: 12px;
            text-align: right;
            padding-right: 6px;
            color: #333;
            white-space: nowrap;
        }

        .seat-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 18px;
            flex-wrap: nowrap;
        }

        .seat-block {
            display: flex;
            gap: 4px;
        }

        .seat {
            width: 26px;
            height: 24px;
            border-radius: 5px;
            border: 1.5px solid #4caf50;
            color: #4caf50;
            font-size: 11px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff;
            flex-shrink: 0;
        }

        @media (max-width: 768px) {
            .seat {
                width: 20px;
                height: 18px;
                font-size: 9px;
                border-width: 1.2px;
            }

            .seat-wrapper {
                gap: 12px;
            }

            .seat-block {
                gap: 3px;
            }

            .row-label {
                font-size: 11px;
            }
        }

        @media (max-width: 480px) {
            .seat {
                width: 16px;
                height: 14px;
                font-size: 8px;
                border-width: 1px;
                border-radius: 4px;
            }

            .seat-wrapper {
                gap: 8px;
            }

            .seat-block {
                gap: 2px;
            }

            .seat-row {
                margin-bottom: 6px;
            }

            .row-label {
                font-size: 10px;
                padding-right: 4px;
            }
        }

        .section-table th,
        .section-table td {
            font-size: 13px;
            vertical-align: middle;
            white-space: nowrap;
        }
    </style>
@endpush

@section('content')

    {{-- ======================================================
   CREATE SEAT SECTION
====================================================== --}}
    {{-- ======================================================
   CREATE SEAT SECTION
====================================================== --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Create Seat Section</h5>
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route('admin.seat-sections.store', $layout->id) }}">
                @csrf

                <div class="row g-3 align-items-end">

                    {{-- ROW --}}
                    <div class="col-md-2 col-6">
                        <label class="form-label">Row</label>
                        <input type="text" name="row_label" value="{{ old('row_label') }}"
                            class="form-control @error('row_label') is-invalid @enderror" placeholder="A" maxlength="2"
                            required>

                        @error('row_label')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- SIDE --}}
                    <div class="col-md-2 col-6">
                        <label class="form-label">Side</label>
                        <select name="section" class="form-control @error('section') is-invalid @enderror" required>
                            <option value="">Select</option>
                            <option value="left" {{ old('section') === 'left' ? 'selected' : '' }}>Left</option>
                            <option value="right" {{ old('section') === 'right' ? 'selected' : '' }}>Right</option>
                        </select>

                        @error('section')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- SEAT COUNT --}}
                    <div class="col-md-3 col-6">
                        <label class="form-label">Seat Count</label>
                        <input type="number" name="seat_count" value="{{ old('seat_count') }}"
                            class="form-control @error('seat_count') is-invalid @enderror" min="1" required>

                        @error('seat_count')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- ORDER INDEX --}}
                    <div class="col-md-3 col-6">
                        <label class="form-label">Order Index</label>
                        <input type="number" name="order_index" value="{{ old('order_index') }}"
                            class="form-control @error('order_index') is-invalid @enderror" min="1" required>

                        @error('order_index')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- SUBMIT --}}
                    <div class="col-md-2 col-12">
                        <button class="btn btn-primary w-100">
                            Add Section
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- ======================================================
   EXISTING SECTIONS
====================================================== --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Existing Sections</h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm mb-0 section-table">
                    <thead>
                        <tr>
                            <th>Row</th>
                            <th>Side</th>
                            <th>Seats</th>
                            <th>Order</th>
                            <th width="40"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($sections as $section)
                            <tr>
                                <td>{{ strtoupper($section->row_label) }}</td>
                                <td>{{ ucfirst($section->section) }}</td>
                                <td>{{ $section->seat_count }}</td>
                                <td>{{ $section->order_index }}</td>
                                <td>
                                    <form method="POST"
                                        action="{{ route('admin.seat-sections.destroy', [$layout->id, $section->id]) }}"
                                        class="delete-section-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-danger btn-delete-section">
                                            ✕
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    No sections defined yet
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ======================================================
   SEAT LAYOUT PREVIEW
====================================================== --}}
    <div class="card">
        <div class="card-header text-center fw-bold">
            Seat Layout Preview
        </div>

        <div class="card-body seat-layout">

            @php $rows = $sections->groupBy('row_label'); @endphp

            @forelse ($rows as $rowLabel => $rowSections)
                @php
                    $left = $rowSections->firstWhere('section', 'left');
                    $right = $rowSections->firstWhere('section', 'right');
                    $leftCount = $left?->seat_count ?? 0;
                    $rightCount = $right?->seat_count ?? 0;
                @endphp

                <div class="seat-row">
                    <div class="row-label">{{ strtoupper($rowLabel) }}</div>

                    <div class="seat-wrapper">
                        @if ($leftCount)
                            <div class="seat-block">
                                @for ($i = 1; $i <= $leftCount; $i++)
                                    <div class="seat">{{ $i }}</div>
                                @endfor
                            </div>
                        @endif

                        @if ($rightCount)
                            <div class="seat-block">
                                @for ($i = $leftCount + 1; $i <= $leftCount + $rightCount; $i++)
                                    <div class="seat">{{ $i }}</div>
                                @endfor
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-muted text-center mb-0">No layout defined yet</p>
            @endforelse

        </div>
    </div>

@endsection

@push('scripts')
    {{-- SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.btn-delete-section').forEach(button => {
                button.addEventListener('click', function() {
                    const form = this.closest('form');

                    Swal.fire({
                        title: 'Delete this section?',
                        text: 'This action cannot be undone.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Yes, delete it'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
@endpush
