@extends('layouts.app')

@section('title', 'Edit Degree - '.config('app.name'))
@section('page-title', 'Edit Degree')
@section('page-subtitle', 'Update degree information')

@section('content')
    <form action="{{ route('degrees.update', $degree->id) }}" method="POST" class="kmp-card" style="max-width: 680px;">
        @csrf
        @method('PUT')

        <div class="kmp-field" style="margin-bottom: 1rem;">
            <label for="name">Degree Name</label>
            <input class="kmp-input" type="text" id="name" name="name" value="{{ old('name', $degree->name) }}" required>
            @error('name')
                <p style="color:red;">{{ $message }}</p>
            @enderror
        </div>

        <div class="kmp-btn-row">
            <button type="submit" class="kmp-btn kmp-btn-primary">Update Degree</button>
            <a href="{{ route('degrees.show', $degree->id) }}" class="kmp-btn kmp-btn-soft">Back</a>
        </div>
    </form>
@endsection
