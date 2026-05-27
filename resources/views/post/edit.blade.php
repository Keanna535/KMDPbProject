@extends('layouts.app')

@section('title', 'Edit Post - '.config('app.name'))
@section('page-title', 'Edit Post')
@section('page-subtitle', 'Update the post title')

@section('content')
    <form action="{{ route('posts.update', $post->id) }}" method="POST" class="kmp-card" style="max-width: 760px;">
        @csrf
        @method('PUT')

        <div class="kmp-field" style="margin-bottom: 1rem;">
            <label for="user_id">User</label>
            <select class="kmp-select" id="user_id" name="user_id" required>
                <option value="">Select user</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}" @selected((string) old('user_id', $post->user_id) === (string) $user->id)>
                        {{ $user->name }} ({{ $user->email }})
                    </option>
                @endforeach
            </select>
            @error('user_id')
                <p style="color:red;">{{ $message }}</p>
            @enderror
        </div>

        <div class="kmp-field" style="margin-bottom: 1rem;">
            <label for="title">Post Title</label>
            <input class="kmp-input" type="text" id="title" name="title" value="{{ old('title', $post->title) }}" required>
            @error('title')
                <p style="color:red;">{{ $message }}</p>
            @enderror
        </div>

        <div class="kmp-field" style="margin-bottom: 1rem;">
            <label for="content">Content</label>
            <textarea class="kmp-textarea" id="content" name="content" rows="6">{{ old('content', $post->content) }}</textarea>
            @error('content')
                <p style="color:red;">{{ $message }}</p>
            @enderror
        </div>

        <div class="kmp-btn-row">
            <button type="submit" class="kmp-btn kmp-btn-primary">Update Post</button>
            <a href="{{ route('posts.show', $post->id) }}" class="kmp-btn kmp-btn-soft">Back</a>
        </div>
    </form>
@endsection
