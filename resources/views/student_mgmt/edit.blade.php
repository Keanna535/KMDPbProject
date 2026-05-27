@extends('layouts.app')

@section('title', 'Edit Student - '.config('app.name'))
@section('page-title', 'Edit Student')
@section('page-subtitle', 'Update student profile details')

@section('content')
    <form action="{{ route('students.update', $student->id) }}" method="POST" class="kmp-card">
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

        @include('student_mgmt.components.form-fields')

        <div class="kmp-btn-row">
            <button type="submit" class="kmp-btn kmp-btn-primary">Update Student</button>
            <a href="{{ route('students.show', $student->id) }}" class="kmp-btn kmp-btn-soft">Back</a>
        </div>
    </form>
@endsection
