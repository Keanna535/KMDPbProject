@php
    $account = $teacher->userAccount ?? null;
    $isActive = (string) old('is_active', isset($account) ? (int) $account->is_active : 1);
    $requiresPassword = ! isset($account);
    $availableAccounts = $availableAccounts ?? collect();
@endphp

<div class="kmp-form-grid">
    <div class="kmp-field">
        <label for="fname">First Name</label>
        <input class="kmp-input" type="text" id="fname" name="fname" value="{{ old('fname', $teacher->fname ?? '') }}" required>
        @error('fname')
            <p style="color:red;">{{ $message }}</p>
        @enderror
    </div>

    <div class="kmp-field">
        <label for="mname">Middle Name</label>
        <input class="kmp-input" type="text" id="mname" name="mname" value="{{ old('mname', $teacher->mname ?? '') }}">
        @error('mname')
            <small class="kmp-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="kmp-field">
        <label for="lname">Last Name</label>
        <input class="kmp-input" type="text" id="lname" name="lname" value="{{ old('lname', $teacher->lname ?? '') }}" required>
        @error('lname')
            <p style="color:red;">{{ $message }}</p>
        @enderror
    </div>

    <div class="kmp-field">
        <label for="contactno">Contact Number</label>
        <input class="kmp-input" type="text" id="contactno" name="contactno" value="{{ old('contactno', $teacher->contactno ?? '') }}" required>
        @error('contactno')
            <p style="color:red;">{{ $message }}</p>
        @enderror
    </div>

    @if (! $account && $availableAccounts->isNotEmpty())
        <div class="kmp-field kmp-span-2">
            <label for="user_account_id">Link Existing Account (optional)</label>
            <select class="kmp-select" id="user_account_id" name="user_account_id">
                <option value="">Create a new account</option>
                @foreach ($availableAccounts as $availableAccount)
                    <option value="{{ $availableAccount->id }}" @selected((string) old('user_account_id') === (string) $availableAccount->id)>
                        {{ $availableAccount->username }} ({{ $availableAccount->email }})
                    </option>
                @endforeach
            </select>
            <p class="kmp-muted" style="margin-top: 0.35rem;">Selecting an account will ignore username, email, and password fields.</p>
            @error('user_account_id')
                <p style="color:red;">{{ $message }}</p>
            @enderror
        </div>
    @endif

    <div class="kmp-field">
        <label for="username">Username</label>
        <input class="kmp-input" type="text" id="username" name="username" value="{{ old('username', $account->username ?? '') }}" required>
        @error('username')
            <p style="color:red;">{{ $message }}</p>
        @enderror
    </div>

    <div class="kmp-field">
        <label for="email">Account Email</label>
        <input class="kmp-input" type="email" id="email" name="email" value="{{ old('email', $account->email ?? '') }}" required>
        @error('email')
            <p style="color:red;">{{ $message }}</p>
        @enderror
    </div>

    <div class="kmp-field">
        <label for="password">Password</label>
        <input class="kmp-input" type="password" id="password" name="password" {{ $requiresPassword ? 'required' : '' }}>
        @if (! $requiresPassword)
            <p class="kmp-muted" style="margin: 0.35rem 0 0; font-size: 0.84rem;">Leave blank to keep the current password.</p>
        @endif
        @error('password')
            <p style="color:red;">{{ $message }}</p>
        @enderror
    </div>

    <div class="kmp-field" style="display: flex; align-items: center; gap: 0.6rem;">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" id="is_active" name="is_active" value="1" @checked($isActive === '1')>
        <label for="is_active" style="margin: 0;">Account is active</label>
        @error('is_active')
            <p style="color:red; margin: 0;">{{ $message }}</p>
        @enderror
    </div>

    <div class="kmp-field kmp-span-2">
        <label for="description">Description</label>
        <textarea class="kmp-textarea" id="description" name="description" placeholder="Add a quick note about this teacher">{{ old('description', $teacher->description ?? '') }}</textarea>
        @error('description')
            <small class="kmp-error">{{ $message }}</small>
        @enderror
    </div>
</div>
