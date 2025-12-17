@extends('layouts.master')

@section('title', 'Users')
@section('page_title', 'Users')

@section('breadcrumb')
    <li class="breadcrumb-item">Users</li>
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
    <h4 class="mb-0"></h4>

    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
        <i data-feather="plus-circle" class="icon-18 me-1"></i>
        Add User
    </a>
</div>

<div class="table-responsive">
    <table class="display" id="data-source-1" style="width:100%">
        <thead>
            <tr>
                <th>Sl No.</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Venue</th>
                <th>Screen</th>
                <th style="width:160px;">Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($users as $index => $user)
                <tr>
                    <td>{{ $index + 1 }}</td>

                    <td>{{ $user->name }}</td>

                    <td>{{ $user->email }}</td>

                    <td>
                        @php $role = $user->getRoleNames()->first(); @endphp
                        <span class="badge {{ $role === 'admin' ? 'bg-primary' : 'bg-success' }}">
                            {{ ucfirst($role) }}
                        </span>
                    </td>

                    <td>{{ $user->venue_name ?? 'N/A' }}</td>

                    <td>{{ $user->screen_name ?? 'N/A' }}</td>

                    <td>
                        <div class="d-flex align-items-center gap-2">

                          
                            {{-- EDIT USER --}}
                            <a href="{{ route('admin.users.edit', $user->id) }}"
                               class="btn btn-primary btn-square"
                               title="Edit User">
                                <i data-feather="edit" class="icon-18"></i>
                            </a>

                            {{-- DELETE USER --}}
                            <form action="{{ route('admin.users.destroy', $user->id) }}"
                                  method="POST"
                                  class="m-0"
                                  onsubmit="return false;">
                                @csrf
                                @method('DELETE')

                                <button type="button"
                                        class="btn btn-danger btn-square"
                                        onclick="confirmDelete(this.form)"
                                        title="Delete User">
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
                title: "Delete User?",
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
