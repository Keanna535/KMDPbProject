@extends('layouts.app')

@section('title', 'Create Student - '.config('app.name'))
@section('page-title', 'Create Student')
@section('page-subtitle', 'Add a new student record to the system')

@section('content')
    <form action="{{ route('students.store') }}" method="POST" class="kmp-card">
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

        @include('student_mgmt.components.form-fields')

        <div class="kmp-btn-row">
            <button type="submit" class="kmp-btn kmp-btn-primary">Save Student</button>
            <a href="{{ route('students.index') }}" class="kmp-btn kmp-btn-soft">Cancel</a>
        </div>
    </form>
@endsection
