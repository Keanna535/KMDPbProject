<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;


class UserAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'person_id',
        'username',
        'email',
        'password',
        'role',
        'is_active',
        'is_password_changed',
        'profile_image_path',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_password_changed' => 'boolean',
        ];
    }

    public function student(): HasOne
    {
        return $this->hasOne(Student::class, 'person_id', 'person_id');
    }

    public function teacher(): HasOne
    {
        return $this->hasOne(Teacher::class, 'person_id', 'person_id');
    }

    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }

    public function profileImageUrl(): ?string
    {
        if (! $this->profile_image_path) {
            return null;
        }

        return Storage::disk('public')->url($this->profile_image_path);
    }
}
