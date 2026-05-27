@extends('layouts.app')

@section('title', 'Create Teacher - '.config('app.name'))
@section('page-title', 'Create Teacher')
@section('page-subtitle', 'Add a new teacher record to the system')

@section('content')
    <form action="{{ route('teachers.store') }}" method="POST" class="kmp-card">
        @csrf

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
            <button type="submit" class="kmp-btn kmp-btn-primary">Save Teacher</button>
            <a href="{{ route('teachers.index') }}" class="kmp-btn kmp-btn-soft">Cancel</a>
        </div>
    </form>
@endsection
