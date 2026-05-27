@forelse ($accounts as $account)
    @include('users.partials.account-row', ['account' => $account])
@empty
    <tr id="user-account-empty-row">
        <td colspan="8" class="kmp-muted">No accounts available.</td>
    </tr>
@endforelse
