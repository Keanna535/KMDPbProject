@extends('layouts.app')

@section('title', 'Edit Teacher - '.config('app.name'))
@section('page-title', 'Edit Teacher')
@section('page-subtitle', 'Update teacher profile details')

@section('content')
    <form action="{{ route('teachers.update', $teacher->id) }}" method="POST" class="kmp-card">
        @csrf
        @method('PUT')

        @if ($errors->any())
            <div class="kmp-alert kmp-alert-danger" role="alert">
                <strong>Please fix the following errors:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @include('teacher_mgmt.components.form-fields')

        <div class="kmp-btn-row">
            <button type="submit" class="kmp-btn kmp-btn-primary">Update Teacher</button>
            <a href="{{ route('teachers.show', $teacher->id) }}" class="kmp-btn kmp-btn-soft">Back</a>
        </div>
    </form>
@endsection
