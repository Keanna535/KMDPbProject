@extends('layouts.app')

@section('title', 'EOMS Policy - '.config('app.name'))
@section('page-title', 'EOMS Policy')
@section('page-subtitle', 'Operational guidelines for educational data workflows')

@section('content')
    <section class="kmp-card">
        <ul class="kmp-list">
            <li>Validate all records before publishing to production views.</li>
            <li>Maintain audit-ready timestamps for student and degree updates.</li>
            <li>Protect clarity with consistent naming and reusable UI components.</li>
            <li>Review data quality every sprint with route and CRUD checks.</li>
        </ul>
    </section>
@endsection
