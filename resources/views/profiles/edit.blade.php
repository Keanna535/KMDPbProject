@extends('layouts.app')

@section('title', 'Edit Profile - '.config('app.name'))
@section('page-title', 'Edit Profile')
@section('page-subtitle', 'Update user profile details')

@section('content')
    <form action="{{ route('profiles.update', $profile->id) }}" method="POST" class="kmp-card" style="max-width: 760px;">
        @csrf
        @method('PUT')

        <div class="kmp-field" style="margin-bottom: 1rem;">
            <label for="user_id">User</label>
            <select class="kmp-select" id="user_id" name="user_id" required>
                <option value="">Select user</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}" @selected((string) old('user_id', $profile->user_id) === (string) $user->id)>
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
            <textarea class="kmp-textarea" id="bio" name="bio" rows="5">{{ old('bio', $profile->bio) }}</textarea>
            @error('bio')
                <p style="color:red;">{{ $message }}</p>
            @enderror
        </div>

        <div class="kmp-btn-row">
            <button type="submit" class="kmp-btn kmp-btn-primary">Update Profile</button>
            <a href="{{ route('profiles.show', $profile->id) }}" class="kmp-btn kmp-btn-soft">Back</a>
        </div>
    </form>
@endsection
