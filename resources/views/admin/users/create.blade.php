@extends('layouts.master')

@section('title', '')
@section('page_title', 'Create Admin / Staff User')

@section('content')

<div class="card">
   

    <div class="card-body">
        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf

            <div class="row g-3">

                {{-- NAME --}}
                <div class="col-md-6">
                    <label class="form-label">Name</label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        class="form-control @error('name') is-invalid @enderror"
                        required>

                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- EMAIL --}}
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="form-control @error('email') is-invalid @enderror"
                        required>

                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- PASSWORD --}}
                <div class="col-md-6">
                    <label class="form-label">Password</label>
                    <input
                        type="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        required>

                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- ROLE --}}
                <div class="col-md-6">
                    <label class="form-label">Role</label>
                    <select
                        name="role"
                        class="form-control @error('role') is-invalid @enderror"
                        required>
                        <option value="">Select role</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="staff" {{ old('role') === 'staff' ? 'selected' : '' }}>Staff</option>
                    </select>

                    @error('role')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- VENUE --}}
                <div class="col-md-6">
                    <label class="form-label">Venue</label>
                    <select
                        name="venue_id"
                        id="venue-select"
                        class="form-control @error('venue_id') is-invalid @enderror"
                        required>
                        <option value="">Select venue</option>
                        @foreach ($venues as $venue)
                            <option
                                value="{{ $venue->id }}"
                                {{ old('venue_id') == $venue->id ? 'selected' : '' }}>
                                {{ $venue->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('venue_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- SCREEN --}}
                <div class="col-md-6">
                    <label class="form-label">Screen</label>
                    <select
                        name="screen_id"
                        id="screen-select"
                        class="form-control @error('screen_id') is-invalid @enderror"
                        required>
                        <option value="">Select screen</option>
                        @foreach ($screens as $screen)
                            <option
                                value="{{ $screen->id }}"
                                data-venue="{{ $screen->venue_id }}"
                                {{ old('screen_id') == $screen->id ? 'selected' : '' }}>
                                {{ $screen->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('screen_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            {{-- ACTIONS --}}
            <div class="mt-4 d-flex justify-content-end gap-2">
                <a href="{{ route('admin.users.index') }}" class="btn btn-light">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    Create User
                </button>
            </div>

        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
    /**
     * Simple venue → screen filter
     * No framework, no magic.
     */
    const venueSelect  = document.getElementById('venue-select');
    const screenSelect = document.getElementById('screen-select');

    function filterScreens() {
        const venueId = venueSelect.value;

        Array.from(screenSelect.options).forEach(option => {
            if (!option.value) return;

            option.hidden = option.dataset.venue !== venueId;
        });

        // Reset screen if mismatched
        if (screenSelect.selectedOptions.length) {
            const selected = screenSelect.selectedOptions[0];
            if (selected.dataset.venue !== venueId) {
                screenSelect.value = '';
            }
        }
    }

    venueSelect.addEventListener('change', filterScreens);

    // Run once on page load (for validation errors)
    filterScreens();
</script>
@endpush
