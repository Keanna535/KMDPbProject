@extends('layouts.app')

@section('title', 'Maintenance Mode - ' . config('app.name'))
@section('page-title', 'System Maintenance')
@section('page-subtitle', 'The platform is temporarily unavailable while we deploy improvements.')

@section('content')
    <section class="kmp-card mtc-maintenance-card">
        <p class="mw-overline">Service Notice</p>
        <h2 class="kmp-section-title mtc-maintenance-title">We are performing scheduled maintenance.</h2>
        <p class="kmp-muted mtc-maintenance-copy">
            We are currently upgrading core features and database services to deliver a faster and more reliable
            experience. Thank you for your patience.
        </p>

        <div class="mtc-status mtc-status-live">
            Status: In progress. You may receive this page while maintenance mode is active.
        </div>

        <div class="mtc-pill-row">
            <span class="mw-pill">HTTP 503</span>
            <span class="mw-pill">Scheduled Upgrade</span>
            <span class="mw-pill">Data Safe</span>
        </div>

        <div class="kmp-grid kmp-grid-2" style="margin-top: 1rem;">
            <article class="kmp-card mw-flow-card">
                <h3 class="kmp-section-title">What is happening?</h3>
                <ul class="kmp-list">
                    <li>Service patching and infrastructure updates.</li>
                    <li>Performance and reliability checks.</li>
                    <li>Database optimization and validation.</li>
                </ul>
            </article>

            <article class="kmp-card mw-flow-card">
                <h3 class="kmp-section-title">What can you do?</h3>
                <ul class="kmp-list">
                    <li>Refresh this page after a few minutes.</li>
                    <li>Use the maintenance route for latest status.</li>
                    <li>Contact support if access is urgently required.</li>
                </ul>
            </article>
        </div>

        <div class="kmp-btn-row">
            <a class="kmp-btn kmp-btn-primary" href="{{ route('maintenance') }}">Refresh Status</a>
            <a class="kmp-btn kmp-btn-soft" href="{{ url()->current() }}">Retry Current Page</a>
        </div>

        <p class="kmp-muted mtc-route-note">
            Support: <a href="mailto:support@mjdcsystem.com">support@mjdcsystem.com</a>
        </p>
    </section>
@endsection
