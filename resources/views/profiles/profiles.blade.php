@extends('layouts.app')

@section('title', 'Profiles - '.config('app.name'))
@section('page-title', 'Profile Management')
@section('page-subtitle', 'Manage user profile records')

@section('content')
    <section class="kmp-card" style="margin-bottom: 1rem;">
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.85rem; flex-wrap: wrap;">
            <p class="kmp-muted" style="margin: 0;"><strong>{{ $profiles->total() }}</strong> profiles found</p>
            <a href="{{ route('profiles.create') }}" class="kmp-btn kmp-btn-primary">Add Profile</a>
        </div>
    </section>

    <section class="kmp-card">
        <div class="kmp-table-wrap">
            <table class="kmp-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Bio</th>
                        <th>Created</th>
                        <th>Updated</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($profiles as $profile)
                        <tr>
                            <td>{{ $profile->id }}</td>
                            <td>{{ $profile->user?->name ?? 'Unassigned' }}</td>
                            <td>{{ $profile->bio ?: '—' }}</td>
                            <td>{{ $profile->created_at?->format('M d, Y') }}</td>
                            <td>{{ $profile->updated_at?->format('M d, Y') }}</td>
                            <td>
                                <div class="kmp-btn-row" style="margin-top: 0;">
                                    <a class="kmp-btn kmp-btn-soft" href="{{ route('profiles.show', $profile->id) }}">View</a>
                                    <a class="kmp-btn kmp-btn-soft" href="{{ route('profiles.edit', $profile->id) }}">Edit</a>
                                    <form action="{{ route('profiles.destroy', $profile->id) }}" method="POST" onsubmit="return confirm('Delete this profile?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="kmp-btn kmp-btn-danger" type="submit">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="kmp-muted">No profiles available. Add your first one.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 0.95rem;">
            {{ $profiles->links() }}
        </div>
    </section>
@endsection
