@extends('layouts.master')

@section('title', 'Screens')
@section('page_title', 'Screens')

@section('breadcrumb')
    <li class="breadcrumb-item">Screens</li>
@endsection

@push('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/datatables.css') }}">

    <style>
        .btn-square {
            width: 38px;
            height: 38px;
            padding: 0 !important;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px !important;
        }

        .icon-18 {
            width: 18px;
            height: 18px;
        }

        /* Toggle Switch */
        .switch {
            position: relative;
            display: inline-block;
            width: 46px;
            height: 22px;
        }

        .switch input {
            display: none;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            background-color: #dadada;
            border-radius: 34px;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            transition: .4s;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 16px;
            width: 16px;
            left: 3px;
            bottom: 3px;
            background: white;
            border-radius: 50%;
            transition: .4s;
        }

        input:checked+.slider {
            background-color: #4caf50;
        }

        input:checked+.slider:before {
            transform: translateX(24px);
        }
    </style>
@endpush

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0"></h4>

        <a href="{{ route('admin.screens.create') }}" class="btn btn-primary">
            <i data-feather="plus-circle" class="icon-18 me-1"></i> Add Screen
        </a>
    </div>

    <div class="table-responsive">
        <table class="display" id="data-source-1" style="width:100%">
            <thead>
                <tr>
                    <th>Sl.No</th>
                    <th>Venue</th>
                    <th>Screen Name</th>
                    <th>Capacity</th>
                    <th>Status</th>
                    <th style="width:120px;">Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($screens as $index => $screen)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $screen->venue->name ?? 'N/A' }}</td>
                        <td>{{ $screen->name }}</td>
                        <td>{{ $screen->capacity ?? 'N/A' }}</td>

                        {{-- STATUS SWITCH --}}
                        <td>
                            <label class="switch">
                                <input type="checkbox" class="toggle-status" data-id="{{ $screen->id }}"
                                    {{ $screen->status === 'active' ? 'checked' : '' }}>
                                <span class="slider"></span>
                            </label>
                        </td>

                        <td class="d-flex gap-2 flex-wrap">

                            {{-- VIEW SCREEN (Seat Layout View) --}}
                            <a href="{{ route('admin.screens.show', $screen) }}" class="btn btn-secondary btn-square"
                                title="View Screen">
                                <i data-feather="eye" class="icon-18"></i>
                            </a>

                            {{-- EDIT SCREEN META --}}
                            <a href="{{ route('admin.screens.edit', $screen) }}" class="btn btn-primary btn-square"
                                title="Edit Screen">
                                <i data-feather="edit" class="icon-18"></i>
                            </a>

                            {{-- SEAT LAYOUT ACTIONS --}}
                            @if (!$screen->hasSeatLayout())
                                {{-- CREATE SEAT LAYOUT --}}
                                <a href="{{ route('admin.screens.seats.create', $screen) }}"
                                    class="btn btn-success btn-square" title="Create Seat Layout">
                                    <i data-feather="grid" class="icon-18"></i>
                                </a>
                            @else
                                {{-- VIEW SEAT LAYOUT --}}
                                <a href="{{ route('admin.screens.show', $screen) }}" class="btn btn-info btn-square"
                                    title="View Seat Layout">
                                    <i data-feather="layout" class="icon-18"></i>
                                </a>

                                {{-- EDIT SEAT LAYOUT --}}
                                @if ($screen->canEditSeats())
                                    <a href="{{ route('admin.screens.seats.edit', $screen) }}"
                                        class="btn btn-warning btn-square" title="Edit Seat Layout">
                                        <i data-feather="grid" class="icon-18"></i>
                                    </a>
                                @endif
                            @endif

                            {{-- DELETE SCREEN --}}
                            <form action="{{ route('admin.screens.destroy', $screen) }}" method="POST"
                                onsubmit="return false;">
                                @csrf
                                @method('DELETE')

                                <button type="button" class="btn btn-danger btn-square" onclick="confirmDelete(this.form)"
                                    title="Delete Screen">
                                    <i data-feather="trash-2" class="icon-18"></i>
                                </button>
                            </form>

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

        // SUCCESS MESSAGE
        @if (session('success'))
            Swal.fire({
                icon: "success",
                title: "Success",
                text: "{{ session('success') }}",
                timer: 1500,
                showConfirmButton: false,
                position: "center"
            });
        @endif

        // DELETE CONFIRMATION
        function confirmDelete(form) {
            Swal.fire({
                title: "Delete Screen?",
                text: "This action cannot be undone.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: "Yes, delete it"
            }).then(result => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }

        // STATUS TOGGLE AJAX
        document.querySelectorAll('.toggle-status').forEach(item => {
            item.addEventListener('change', function() {

                let screenId = this.dataset.id;
                let newStatus = this.checked ? "active" : "inactive";

                fetch("{{ route('admin.screens.toggle-status') }}", {
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": "{{ csrf_token() }}",
                            "Content-Type": "application/json"
                        },
                        body: JSON.stringify({
                            id: screenId,
                            status: newStatus
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                icon: "success",
                                title: "Updated",
                                text: `Screen is now ${data.status.toUpperCase()}.`,
                                timer: 1200,
                                showConfirmButton: false,
                                position: "center"
                            });
                        }
                    })
                    .catch(() => {
                        Swal.fire({
                            icon: "error",
                            title: "Failed",
                            text: "Could not update status.",
                        });

                        // rollback toggle
                        this.checked = !this.checked;
                    });

            });
        });
    </script>
@endpush
