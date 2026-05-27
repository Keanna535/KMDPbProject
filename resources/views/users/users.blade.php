@extends('layouts.app')

@section('title', 'User Accounts - '.config('app.name'))
@section('page-title', 'User Accounts')
@section('page-subtitle', 'Manage login accounts, roles, and student or teacher links')

@section('content')
    <section
        id="user-account-app"
        class="account-shell"
        data-index-url="{{ route('accounts.index') }}"
        data-create-url="{{ route('accounts.create') }}"
        data-store-url="{{ route('accounts.store') }}"
        data-export-pdf-url="{{ route('accounts.export.pdf') }}"
        data-export-excel-url="{{ route('accounts.export.excel') }}"
    >
        <div id="ajax-status" class="kmp-alert account-status" role="status" aria-live="polite" style="display: none;"></div>

        <section class="kmp-card account-toolbar">
            <div class="account-toolbar-copy">
                <p class="account-kicker">Account Directory</p>
                <h2 class="account-toolbar-title">Login access and record links</h2>
                <p class="kmp-muted account-total">
                    <strong id="account-count">{{ $accounts->total() }}</strong>
                    <span id="account-count-label">{{ $accounts->total() === 1 ? 'account' : 'accounts' }}</span> found
                </p>
            </div>

            <div class="account-toolbar-actions" role="search">
                <input
                    id="account-search"
                    class="kmp-input account-search"
                    type="search"
                    value="{{ $search ?? '' }}"
                    placeholder="Search username, email, role, or name"
                    autocomplete="off"
                >
                <button class="kmp-btn kmp-btn-soft" type="button" id="account-search-submit">Search</button>
                <button class="kmp-btn kmp-btn-soft" type="button" id="account-search-clear">Clear</button>
                <a class="kmp-btn kmp-btn-soft" href="{{ route('accounts.export.pdf', ['q' => $search ?? '']) }}" id="account-export-pdf">PDF</a>
                <a class="kmp-btn kmp-btn-soft" href="{{ route('accounts.export.excel', ['q' => $search ?? '']) }}" id="account-export-excel">Excel</a>
                <button class="kmp-btn kmp-btn-primary" type="button" id="account-new">New Account</button>
            </div>
        </section>

        <section class="kmp-card account-table-card">
            <div class="account-table-head">
                <div>
                    <p class="account-kicker">Accounts</p>
                    <h2 class="kmp-section-title account-section-title">Manage users</h2>
                </div>
            </div>

            <div class="kmp-table-wrap account-table-wrap" aria-live="polite">
                <table class="kmp-table account-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Photo</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Linked Record</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="user-account-table-body">
                        @include('users.partials.account-table-rows', ['accounts' => $accounts])
                    </tbody>
                </table>
            </div>

            <div id="user-account-pagination" class="account-pagination">
                {{ $accounts->links() }}
            </div>
        </section>

        <div class="kmp-modal" id="account-form-modal" aria-hidden="true">
            <div class="kmp-modal-backdrop" data-modal-close></div>
            <section class="kmp-modal-dialog account-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="account-modal-title">
                <header class="kmp-modal-header">
                    <div>
                        <p class="account-kicker" id="account-modal-mode">Account</p>
                        <h2 id="account-modal-title">New Account</h2>
                    </div>
                    <button class="kmp-modal-close" type="button" data-modal-close aria-label="Close account modal">x</button>
                </header>

                <div
                    id="user-account-panel"
                    data-mode="create"
                    data-action="{{ route('accounts.store') }}"
                    data-store-url="{{ route('accounts.store') }}"
                >
                    <input type="hidden" id="account_id" name="account_id" value="">

                    <div id="account-modal-fields" class="kmp-form-grid account-modal-fields">
                        @include('users.partials.account-form-fields', ['account' => null])
                    </div>

                    <div class="kmp-btn-row account-modal-actions">
                        <button type="button" class="kmp-btn kmp-btn-primary" id="account-submit">Create Account</button>
                        <button type="button" class="kmp-btn kmp-btn-soft" data-modal-close>Cancel</button>
                    </div>
                </div>
            </section>
        </div>

        <div class="kmp-modal" id="account-detail-modal" aria-hidden="true">
            <div class="kmp-modal-backdrop" data-modal-close></div>
            <section class="kmp-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="account-detail-title">
                <header class="kmp-modal-header">
                    <div>
                        <p class="account-kicker">Account Details</p>
                        <h2 id="account-detail-title">Account profile</h2>
                    </div>
                    <button class="kmp-modal-close" type="button" data-modal-close aria-label="Close detail modal">x</button>
                </header>
                <div id="account-detail-body" class="account-detail-body"></div>
            </section>
        </div>

        <div class="kmp-modal" id="account-image-modal" aria-hidden="true">
            <div class="kmp-modal-backdrop" data-modal-close></div>
            <section class="kmp-modal-dialog account-image-dialog" role="dialog" aria-modal="true" aria-labelledby="account-image-title">
                <header class="kmp-modal-header">
                    <div>
                        <p class="account-kicker">Profile Image</p>
                        <h2 id="account-image-title">Upload image</h2>
                    </div>
                    <button class="kmp-modal-close" type="button" data-modal-close aria-label="Close image upload modal">x</button>
                </header>

                <form id="account-image-form" enctype="multipart/form-data">
                    <p class="account-delete-copy">
                        Upload a profile image for <strong id="account-image-name">this account</strong>.
                    </p>

                    <div class="kmp-field account-image-field">
                        <label for="account_image">Image</label>
                        <input class="kmp-input" type="file" id="account_image" name="image" accept="image/jpeg,image/png,image/webp" required>
                        <p class="kmp-muted account-help-text">JPG, PNG, or WebP up to 2 MB. The image is saved as a 300x300 profile photo.</p>
                        <small class="kmp-error" data-error-for="image"></small>
                    </div>

                    <div class="kmp-btn-row account-modal-actions">
                        <button type="submit" class="kmp-btn kmp-btn-primary" id="account-image-submit">Upload Image</button>
                        <button type="button" class="kmp-btn kmp-btn-soft" data-modal-close>Cancel</button>
                    </div>
                </form>
            </section>
        </div>

        <div class="kmp-modal" id="account-delete-modal" aria-hidden="true">
            <div class="kmp-modal-backdrop" data-modal-close></div>
            <section class="kmp-modal-dialog account-delete-dialog" role="dialog" aria-modal="true" aria-labelledby="account-delete-title">
                <header class="kmp-modal-header">
                    <div>
                        <p class="account-kicker">Delete Account</p>
                        <h2 id="account-delete-title">Confirm deletion</h2>
                    </div>
                    <button class="kmp-modal-close" type="button" data-modal-close aria-label="Close delete modal">x</button>
                </header>

                <p class="account-delete-copy">
                    Delete <strong id="account-delete-name">this account</strong>? This removes the login account and cannot be undone.
                </p>

                <div class="kmp-btn-row account-modal-actions">
                    <button type="button" class="kmp-btn kmp-btn-danger" id="account-delete-confirm">Delete Account</button>
                    <button type="button" class="kmp-btn kmp-btn-soft" data-modal-close>Cancel</button>
                </div>
            </section>
        </div>
    </section>
@endsection
