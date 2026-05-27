@extends('layouts.app')

@section('title', 'Degrees - '.config('app.name'))
@section('page-title', 'Degree Management')
@section('page-subtitle', 'Maintain available degree options for student records')

@section('content')
    <section class="kmp-card" style="margin-bottom: 1rem;">
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.85rem; flex-wrap: wrap;">
            <p class="kmp-muted" style="margin: 0;"><strong>{{ $degrees->total() }}</strong> degrees found</p>
            <form method="GET" action="{{ route('degrees.index') }}" style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                <input class="kmp-input" style="width: min(260px, 100%);" type="search" name="q" value="{{ $search ?? '' }}" placeholder="Search degrees">
                <button class="kmp-btn kmp-btn-soft" type="submit">Search</button>
                <a href="{{ route('degrees.index') }}" class="kmp-btn kmp-btn-soft">Clear</a>
            </form>
            <a href="{{ route('degrees.create') }}" class="kmp-btn kmp-btn-primary">Add Degree</a>
        </div>
    </section>

    <section class="kmp-card">
        <div class="kmp-table-wrap">
            <table class="kmp-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Created</th>
                        <th>Updated</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($degrees as $degree)
                        <tr>
                            <td>{{ $degree->id }}</td>
                            <td>{{ $degree->name }}</td>
                            <td>{{ $degree->created_at?->format('M d, Y') }}</td>
                            <td>{{ $degree->updated_at?->format('M d, Y') }}</td>
                            <td>
                                <div class="kmp-btn-row" style="margin-top: 0;">
                                    <a class="kmp-btn kmp-btn-soft" href="{{ route('degrees.show', $degree->id) }}">View</a>
                                    <a class="kmp-btn kmp-btn-soft" href="{{ route('degrees.edit', $degree->id) }}">Edit</a>
                                    <form action="{{ route('degrees.destroy', $degree->id) }}" method="POST" onsubmit="return confirm('Delete this degree?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="kmp-btn kmp-btn-danger" type="submit">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="kmp-muted">No degrees available. Add your first one.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 0.95rem;">
            {{ $degrees->links() }}
        </div>
    </section>
@endsection
