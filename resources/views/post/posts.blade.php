@extends('layouts.app')

@section('title', 'Posts - '.config('app.name'))
@section('page-title', 'Post Management')
@section('page-subtitle', 'Manage post titles in the system')

@section('content')
    <section class="kmp-card" style="margin-bottom: 1rem;">
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.85rem; flex-wrap: wrap;">
            <p class="kmp-muted" style="margin: 0;"><strong>{{ $posts->total() }}</strong> posts found</p>
            <a href="{{ route('posts.create') }}" class="kmp-btn kmp-btn-primary">Add Post</a>
        </div>
    </section>

    <section class="kmp-card">
        <div class="kmp-table-wrap">
            <table class="kmp-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Title</th>
                        <th>Created</th>
                        <th>Updated</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($posts as $post)
                        <tr>
                            <td>{{ $post->id }}</td>
                            <td>{{ $post->user?->name ?? 'Unassigned' }}</td>
                            <td>{{ $post->title }}</td>
                            <td>{{ $post->created_at?->format('M d, Y') }}</td>
                            <td>{{ $post->updated_at?->format('M d, Y') }}</td>
                            <td>
                                <div class="kmp-btn-row" style="margin-top: 0;">
                                    <a class="kmp-btn kmp-btn-soft" href="{{ route('posts.show', $post->id) }}">View</a>
                                    <a class="kmp-btn kmp-btn-soft" href="{{ route('posts.edit', $post->id) }}">Edit</a>
                                    <form action="{{ route('posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Delete this post?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="kmp-btn kmp-btn-danger" type="submit">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="kmp-muted">No posts available. Add your first one.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 0.95rem;">
            {{ $posts->links() }}
        </div>
    </section>
@endsection
