@extends('layouts.app')

@section('title', 'Create Account - '.config('app.name'))
@section('page-title', 'Create Account')
@section('page-subtitle', 'Account creation now happens from the accounts page')

@section('content')
    <section class="kmp-card">
        <h2 class="kmp-section-title">Use the account modal</h2>
        <p class="kmp-muted">Open the accounts page and choose New Account to create a login account.</p>
        <div class="kmp-btn-row">
            <a href="{{ route('accounts.index') }}" class="kmp-btn kmp-btn-primary">Back to Accounts</a>
        </div>
    </section>
@endsection
