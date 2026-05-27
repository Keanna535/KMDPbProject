@extends('layouts.app')

@section('title', 'Account Details - '.config('app.name'))
@section('page-title', 'Account Details')
@section('page-subtitle', 'Account details now open from the accounts page')

@section('content')
    <section class="kmp-card">
        <h2 class="kmp-section-title">Use the account modal</h2>
        <p class="kmp-muted">Open the accounts page and choose View on the account row.</p>
        <div class="kmp-btn-row">
            <a href="{{ route('accounts.index') }}" class="kmp-btn kmp-btn-primary">Back to Accounts</a>
        </div>
    </section>
@endsection
