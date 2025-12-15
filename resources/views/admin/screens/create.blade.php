@extends('layouts.master')

@section('title', 'Create Screen')
@section('page_title', 'Create Screen')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.screens.index') }}">Screens</a>
    </li>
    <li class="breadcrumb-item active">
        Create Screen
    </li>
@endsection

@section('content')
<div class="row justify-content-center">

    <div class="col-lg-6 col-md-8 col-sm-12">
        <div class="card">
            <div class="card-body">

                <h5 class="fw-bold mb-4">Screen Details</h5>

                {{-- Validation Errors --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.screens.store') }}">
                    @csrf

                    {{-- Venue --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Venue</label>
                        <select name="venue_id"
                                class="form-control @error('venue_id') is-invalid @enderror"
                                required>
                            <option value="">Select Venue</option>
                            @foreach ($venues as $venue)
                                <option value="{{ $venue->id }}"
                                    {{ old('venue_id') == $venue->id ? 'selected' : '' }}>
                                    {{ $venue->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('venue_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Screen Name --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Screen Name</label>
                        <input type="text"
                               name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}"
                               placeholder="e.g. Screen 1"
                               required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status"
                                class="form-control @error('status') is-invalid @enderror"
                                required>
                            <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>
                                Active
                            </option>
                            <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Actions --}}
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            Create Screen
                        </button>

                        <a href="{{ route('admin.screens.index') }}"
                           class="btn btn-secondary">
                            Cancel
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>

</div>
@endsection
