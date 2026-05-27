@extends('layouts.app')

@section('title', 'Edit Course - '.config('app.name'))
@section('page-title', 'Edit Course')
@section('page-subtitle', 'Update course information')

@section('content')
    <form action="{{ route('courses.update', $course->id) }}" method="POST" class="kmp-card" style="max-width: 760px;">
        @csrf
        @method('PUT')

        <div class="kmp-field" style="margin-bottom: 1rem;">
            <label for="name">Course Name</label>
            <input class="kmp-input" type="text" id="name" name="name" value="{{ old('name', $course->name) }}" required>
            @error('name')
                <p style="color:red;">{{ $message }}</p>
            @enderror
        </div>

        <div class="kmp-field" style="margin-bottom: 1rem;">
            <label for="description">Description</label>
            <textarea class="kmp-textarea" id="description" name="description" rows="5">{{ old('description', $course->description) }}</textarea>
            @error('description')
                <p style="color:red;">{{ $message }}</p>
            @enderror
        </div>

        <div class="kmp-btn-row">
            <button type="submit" class="kmp-btn kmp-btn-primary">Update Course</button>
            <a href="{{ route('courses.show', $course->id) }}" class="kmp-btn kmp-btn-soft">Back</a>
        </div>
    </form>
@endsection
