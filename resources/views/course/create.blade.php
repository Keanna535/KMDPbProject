@extends('layouts.app')

@section('title', 'Create Course - '.config('app.name'))
@section('page-title', 'Create Course')
@section('page-subtitle', 'Add a new course record')

@section('content')
    <form action="{{ route('courses.store') }}" method="POST" class="kmp-card" style="max-width: 760px;">
        @csrf

        <div class="kmp-field" style="margin-bottom: 1rem;">
            <label for="name">Course Name</label>
            <input class="kmp-input" type="text" id="name" name="name" value="{{ old('name') }}" required>
            @error('name')
                <p style="color:red;">{{ $message }}</p>
            @enderror
        </div>

        <div class="kmp-field" style="margin-bottom: 1rem;">
            <label for="description">Description</label>
            <textarea class="kmp-textarea" id="description" name="description" rows="5">{{ old('description') }}</textarea>
            @error('description')
                <p style="color:red;">{{ $message }}</p>
            @enderror
        </div>

        <div class="kmp-btn-row">
            <button type="submit" class="kmp-btn kmp-btn-primary">Create Course</button>
            <a href="{{ route('courses.index') }}" class="kmp-btn kmp-btn-soft">Cancel</a>
        </div>
    </form>
@endsection
