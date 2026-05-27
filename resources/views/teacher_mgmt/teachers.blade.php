@extends('layouts.app')

@section('title', 'Teachers - '.config('app.name'))
@section('page-title', 'Teacher Management')
@section('page-subtitle', 'List and manage all teacher records')

@section('content')
    <section class="kmp-card" style="margin-bottom: 1rem;">
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.85rem; flex-wrap: wrap;">
            <p class="kmp-muted" style="margin: 0;"><strong>{{ $teachers->total() }}</strong> teacher records found</p>
            <form method="GET" action="{{ route('teachers.index') }}" style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                <input class="kmp-input" style="width: min(260px, 100%);" type="search" name="q" value="{{ $search ?? '' }}" placeholder="Search teachers">
                <button class="kmp-btn kmp-btn-soft" type="submit">Search</button>
                <a href="{{ route('teachers.index') }}" class="kmp-btn kmp-btn-soft">Clear</a>
            </form>
            <a href="{{ route('teachers.create') }}" class="kmp-btn kmp-btn-primary">Add Teacher</a>
        </div>
    </section>

    <section class="kmp-card">
        <div class="kmp-table-wrap">
            <table class="kmp-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Account Email</th>
                        <th>Contact</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($teachers as $teacher)
                        <tr>
                            <td>{{ $teachers->firstItem() + $loop->index }}</td>
                            <td>{{ $teacher->full_name }}</td>
                            <td>{{ $teacher->userAccount->email ?? 'No account linked' }}</td>
                            <td>{{ $teacher->contactno }}</td>
                            <td>
                                <div class="kmp-btn-row" style="margin-top: 0;">
                                    <a class="kmp-btn kmp-btn-soft" href="{{ route('teachers.show', $teacher->id) }}">View</a>
                                    <a class="kmp-btn kmp-btn-soft" href="{{ route('teachers.edit', $teacher->id) }}">Edit</a>
                                    <form action="{{ route('teachers.destroy', $teacher->id) }}" method="POST" onsubmit="return confirm('Delete this teacher record?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="kmp-btn kmp-btn-danger" type="submit">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="kmp-muted">No teachers found. Add your first teacher.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 0.95rem;">
            {{ $teachers->links() }}
        </div>
    </section>
@endsection
