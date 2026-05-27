@php
    $linkedName = $account->student?->full_name ?? $account->teacher?->full_name;
    $profileImageUrl = $account->profileImageUrl();
@endphp

<tr id="account-row-{{ $account->id }}" data-account-id="{{ $account->id }}">
    <td class="account-id">#{{ $account->id }}</td>
    <td>
        @if ($profileImageUrl)
            <img class="account-avatar" src="{{ $profileImageUrl }}" alt="{{ $account->username }} profile image">
        @else
            <span class="account-avatar account-avatar-empty" aria-label="No profile image">
                {{ strtoupper(substr($account->username, 0, 1)) }}
            </span>
        @endif
    </td>
    <td>
        <strong>{{ $account->username }}</strong>
    </td>
    <td>{{ $account->email }}</td>
    <td>
        <span class="account-badge account-badge-role">{{ ucfirst($account->role) }}</span>
    </td>
    <td>
        <span class="account-badge {{ $account->is_active ? 'account-badge-active' : 'account-badge-inactive' }}">
            {{ $account->is_active ? 'Active' : 'Inactive' }}
        </span>
    </td>
    <td>{{ $linkedName ?: 'Not linked' }}</td>
    <td>
        <div class="account-row-actions">
            <button
                class="kmp-btn kmp-btn-soft account-action-btn js-account-view"
                type="button"
                data-url="{{ route('accounts.show', $account->id) }}"
            >View</button>
            <button
                class="kmp-btn kmp-btn-soft account-action-btn js-account-edit"
                type="button"
                data-edit-url="{{ route('accounts.edit', $account->id) }}"
                data-update-url="{{ route('accounts.update', $account->id) }}"
            >Edit</button>
            <button
                class="kmp-btn kmp-btn-soft account-action-btn js-account-image"
                type="button"
                data-url="{{ route('accounts.image.store', $account->id) }}"
                data-name="{{ $account->username }}"
            >Upload Image</button>
            <button
                class="kmp-btn kmp-btn-danger account-action-btn js-account-delete"
                type="button"
                data-url="{{ route('accounts.destroy', $account->id) }}"
                data-id="{{ $account->id }}"
                data-name="{{ $account->username }}"
            >Delete</button>
        </div>
    </td>
</tr>
