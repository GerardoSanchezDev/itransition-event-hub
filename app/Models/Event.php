<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'date',
        'time',
        'location',
        'max_attendees',
        'user_id',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function categories(): BelongsToMany{
        return $this->belongsToMany(Category::class);
    }

    public function registrations()
    {
        return $this->belongsToMany(User::class)
            ->withTimestamps();
    }

    public function registrationsCount(): int
    {
        return $this->registrations()->count();
    }

    public function isFull(): bool
    {
        return $this->registrationsCount() >= $this->max_attendees;
    }

}
