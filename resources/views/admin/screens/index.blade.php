@extends('layouts.master')

@section('title', 'Screens')
@section('page_title', 'Screens')

@section('breadcrumb')
    <li class="breadcrumb-item">Screens</li>
@endsection

@push('css')
    <link rel="stylesheet" href="{{ asset('assets/css/vendors/datatables.css') }}">

    <style>
        .btn-square {
            width: 38px;
            height: 38px;
            padding: 0 !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px !important;
        }

        .icon-18 {
            width: 18px;
            height: 18px;
        }
    </style>
@endpush

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Screens</h4>

    <a href="{{ route('admin.screens.create') }}" class="btn btn-primary">
        <i data-feather="plus-circle" class="icon-18 me-1"></i>
        Add Screen
    </a>
</div>

<div class="table-responsive">
    <table class="display" id="data-source-1" style="width:100%">
        <thead>
            <tr>
                <th>#</th>
                <th>Venue</th>
                <th>Screen</th>
                <th>Capacity</th>
                <th>Status</th>
                <th style="width:160px;">Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($screens as $index => $screen)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $screen->venue->name ?? 'N/A' }}</td>
                    <td>{{ $screen->name }}</td>
                    <td>{{ $screen->capacity ?? 'N/A' }}</td>

                    <td>
                        <span class="badge {{ $screen->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                            {{ ucfirst($screen->status) }}
                        </span>
                    </td>

                    <td>
                        <div class="d-flex align-items-center gap-2">

                            {{-- SEAT LAYOUT --}}
                            @if ($screen->seatLayout)
                                <a href="{{ route('admin.seat-layouts.show', $screen->seatLayout->id) }}"
                                   class="btn btn-warning btn-square"
                                   title="Edit Seat Layout">
                                    <i data-feather="grid" class="icon-18"></i>
                                </a>
                            @else
                                <form method="POST"
                                      action="{{ route('admin.seat-layouts.store') }}"
                                      class="m-0">
                                    @csrf
                                    <input type="hidden" name="screen_id" value="{{ $screen->id }}">
                                    <button type="submit"
                                            class="btn btn-outline-warning btn-square"
                                            title="Create Seat Layout">
                                        <i data-feather="grid" class="icon-18"></i>
                                    </button>
                                </form>
                            @endif

                            {{-- EDIT SCREEN --}}
                            <a href="{{ route('admin.screens.edit', $screen) }}"
                               class="btn btn-primary btn-square"
                               title="Edit Screen">
                                <i data-feather="edit" class="icon-18"></i>
                            </a>

                            {{-- DELETE SCREEN --}}
                            <form action="{{ route('admin.screens.destroy', $screen) }}"
                                  method="POST"
                                  class="m-0"
                                  onsubmit="return false;">
                                @csrf
                                @method('DELETE')

                                <button type="button"
                                        class="btn btn-danger btn-square"
                                        onclick="confirmDelete(this.form)"
                                        title="Delete Screen">
                                    <i data-feather="trash-2" class="icon-18"></i>
                                </button>
                            </form>

                        </div>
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        feather.replace();

        function confirmDelete(form) {
            Swal.fire({
                title: "Delete Screen?",
                text: "This action cannot be undone.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                confirmButtonText: "Yes, delete it"
            }).then(result => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }
    </script>
@endpush
