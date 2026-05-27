<?php

namespace App\Exports;

use App\Models\UserAccount;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UserAccountsExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    public function __construct(private readonly Collection $accounts)
    {
    }

    public function collection(): Collection
    {
        return $this->accounts;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Username',
            'Email',
            'Role',
            'Status',
            'Linked Record',
            'Profile Image',
            'Updated At',
        ];
    }

    public function map($account): array
    {
        /** @var UserAccount $account */
        return [
            $account->id,
            $account->username,
            $account->email,
            ucfirst($account->role),
            $account->is_active ? 'Active' : 'Inactive',
            $account->student?->full_name ?? $account->teacher?->full_name ?? 'Not linked',
            $account->profile_image_path ?: 'No image',
            $account->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
