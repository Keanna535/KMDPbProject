<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>User Accounts Report</title>
    <style>
        body {
            color: #1f2937;
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            line-height: 1.35;
        }

        h1 {
            margin: 0;
            color: #4c1d95;
            font-size: 24px;
        }

        .meta {
            margin: 6px 0 18px;
            color: #475569;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #d8b4fe;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #f3e8ff;
            color: #4c1d95;
            font-size: 11px;
            text-transform: uppercase;
        }

        .status-active {
            color: #166534;
            font-weight: 700;
        }

        .status-inactive {
            color: #475569;
            font-weight: 700;
        }

        .empty {
            color: #64748b;
            text-align: center;
        }
    </style>
</head>
<body>
    <h1>User Accounts Report</h1>
    <p class="meta">
        Generated: {{ $generatedAt->format('M d, Y h:i A') }}
        @if ($search !== '')
            | Search: {{ $search }}
        @endif
        | Total: {{ $accounts->count() }}
    </p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Linked Record</th>
                <th>Profile Image</th>
                <th>Updated At</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($accounts as $account)
                <tr>
                    <td>#{{ $account->id }}</td>
                    <td>{{ $account->username }}</td>
                    <td>{{ $account->email }}</td>
                    <td>{{ ucfirst($account->role) }}</td>
                    <td class="{{ $account->is_active ? 'status-active' : 'status-inactive' }}">
                        {{ $account->is_active ? 'Active' : 'Inactive' }}
                    </td>
                    <td>{{ $account->student?->full_name ?? $account->teacher?->full_name ?? 'Not linked' }}</td>
                    <td>{{ $account->profile_image_path ?: 'No image' }}</td>
                    <td>{{ $account->updated_at?->format('M d, Y h:i A') }}</td>
                </tr>
            @empty
                <tr>
                    <td class="empty" colspan="8">No user accounts found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
