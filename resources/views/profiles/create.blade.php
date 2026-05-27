@extends('layouts.app')

@section('title', 'Create Profile - '.config('app.name'))
@section('page-title', 'Create Profile')
@section('page-subtitle', 'Assign a profile to a user')

@section('content')
    <form action="{{ route('profiles.store') }}" method="POST" class="kmp-card" style="max-width: 760px;">
        @csrf

        <div class="kmp-field" style="margin-bottom: 1rem;">
            <label for="user_id">User</label>
            <select class="kmp-select" id="user_id" name="user_id" required>
                <option value="">Select user</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}" @selected((string) old('user_id') === (string) $user->id)>
                        {{ $user->name }} ({{ $user->email }})
                    </option>
                @endforeach
            </select>
            @error('user_id')
                <p style="color:red;">{{ $message }}</p>
            @enderror
        </div>

        <div class="kmp-field" style="margin-bottom: 1rem;">
            <label for="bio">Bio</label>
            <textarea class="kmp-textarea" id="bio" name="bio" rows="5">{{ old('bio') }}</textarea>
            @error('bio')
                <p style="color:red;">{{ $message }}</p>
            @enderror
        </div>

        <div class="kmp-btn-row">
            <button type="submit" class="kmp-btn kmp-btn-primary">Create Profile</button>
            <a href="{{ route('profiles.index') }}" class="kmp-btn kmp-btn-soft">Cancel</a>
        </div>
    </form>
@endsection
