@php
    $profileImageUrl = $account->profileImageUrl();
@endphp

<div class="account-detail-summary account-detail-summary-with-image">
    @if ($profileImageUrl)
        <img class="account-detail-avatar" src="{{ $profileImageUrl }}" alt="{{ $account->username }} profile image">
    @else
        <span class="account-detail-avatar account-avatar-empty" aria-label="No profile image">
            {{ strtoupper(substr($account->username, 0, 1)) }}
        </span>
    @endif
    <div>
        <h3>{{ $account->username }}</h3>
        <p class="kmp-muted">{{ $account->email }}</p>
    </div>
</div>

<div class="account-detail-grid">
    <article class="account-detail-item">
        <span>Role</span>
        <strong>{{ ucfirst($account->role) }}</strong>
    </article>
    <article class="account-detail-item">
        <span>Status</span>
        <strong>{{ $account->is_active ? 'Active' : 'Inactive' }}</strong>
    </article>
    <article class="account-detail-item">
        <span>Linked Record</span>
        <strong>{{ $account->student?->full_name ?? $account->teacher?->full_name ?? 'Not linked' }}</strong>
    </article>
    <article class="account-detail-item">
        <span>Last Updated</span>
        <strong>{{ $account->updated_at?->format('M d, Y h:i A') }}</strong>
    </article>
</div>
