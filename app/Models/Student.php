<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'person_id',
        'degree_id',
    ];

    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }

    public function degree(): BelongsTo
    {
        return $this->belongsTo(Degree::class, 'degree_id');
    }

    public function userAccount(): BelongsTo
    {
        return $this->belongsTo(UserAccount::class, 'person_id', 'person_id');
    }

    public function getFullNameAttribute(): string
    {
        return $this->person?->full_name ?? '';
    }

    public function getFnameAttribute(): ?string
    {
        return $this->person?->first_name;
    }

    public function getMnameAttribute(): ?string
    {
        return $this->person?->middle_name;
    }

    public function getLnameAttribute(): ?string
    {
        return $this->person?->last_name;
    }

    public function getContactnoAttribute(): ?string
    {
        return $this->person?->contact_number;
    }

    public function getDescriptionAttribute(): ?string
    {
        return $this->person?->description;
    }

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'course_student', 'student_id', 'course_id')
            ->using(Course_Student::class)
            ->withTimestamps();
    }
}
