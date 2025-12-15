@extends('layouts.master')

@section('title', 'Shows')
@section('page_title', 'Shows')

@section('breadcrumb')
    <li class="breadcrumb-item active">Shows</li>
@endsection

@section('content')

{{-- =========================
    Filters
========================= --}}
<div class="card mb-3">
    <div class="card-body">

        <form method="GET" action="{{ route('admin.shows.index') }}" class="row g-3">

            <div class="col-md-2">
                <label class="form-label">Venue</label>
                <select name="venue_id" class="form-select">
                    <option value="">All</option>
                    @foreach ($venues as $venue)
                        <option value="{{ $venue->id }}" @selected(request('venue_id') == $venue->id)>
                            {{ $venue->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">Screen</label>
                <select name="screen_id" class="form-select">
                    <option value="">All</option>
                    @foreach ($screens as $screen)
                        <option value="{{ $screen->id }}" @selected(request('screen_id') == $screen->id)>
                            {{ $screen->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">Movie</label>
                <select name="movie_id" class="form-select">
                    <option value="">All</option>
                    @foreach ($movies as $movie)
                        <option value="{{ $movie->id }}" @selected(request('movie_id') == $movie->id)>
                            {{ $movie->title }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">Language</label>
                <select name="language" class="form-select">
                    <option value="">All</option>
                    @foreach ($languages as $lang)
                        <option value="{{ $lang }}" @selected(request('language') == $lang)>
                            {{ strtoupper($lang) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">Day</label>
                <select name="day" class="form-select">
                    <option value="">All</option>
                    @for ($i = 1; $i <= 7; $i++)
                        <option value="{{ $i }}" @selected(request('day') == $i)>
                            Day {{ $i }}
                        </option>
                    @endfor
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">Slot</label>
                <select name="slot_id" class="form-select">
                    <option value="">All</option>
                    @foreach ($slots as $slot)
                        <option value="{{ $slot->id }}" @selected(request('slot_id') == $slot->id)>
                            {{ $slot->start_time }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 d-flex gap-2">
                <button class="btn btn-primary">Search</button>
                <a href="{{ route('admin.shows.index') }}" class="btn btn-secondary">Reset</a>
            </div>

        </form>

    </div>
</div>

{{-- =========================
    Shows Table
========================= --}}
<div class="card">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Movie</th>
                        <th>Language</th>
                        <th>Venue</th>
                        <th>Screen</th>
                        <th>Slot</th>
                        <th>Day</th>
                        <th>Status</th>
                        <th style="width: 90px;">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($shows as $index => $show)
                        <tr>
                            <td>{{ $shows->firstItem() + $index }}</td>

                            <td>
                                <strong>{{ $show->movie->title }}</strong>
                            </td>

                            <td>{{ strtoupper($show->movie->language) }}</td>

                            <td>{{ $show->venue->name }}</td>

                            <td>{{ $show->screen->name }}</td>

                            <td>{{ $show->slot->start_time }}</td>

                            <td>Day {{ $show->day }}</td>

                            <td>
                                <span class="badge {{ $show->status === 'active' ? 'bg-success' : 'bg-danger' }}">
                                    {{ ucfirst($show->status) }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('admin.shows.show', $show) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted">
                                No shows found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-3">
            {{ $shows->withQueryString()->links() }}
        </div>

    </div>
</div>

@endsection
