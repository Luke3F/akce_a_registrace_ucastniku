<?php

namespace App\Models;

use Database\Factories\EventFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    /** @use HasFactory<EventFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'location',
        'starts_at',
        'capacity',
        'published',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'capacity' => 'integer',
            'published' => 'boolean',
        ];
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    /** Akce viditelné veřejnosti: publikované a budoucí. */
    public function scopePubliclyVisible(Builder $query): void
    {
        $query->where('published', true)->where('starts_at', '>', now());
    }

    /** Filtr podle měsíce ve formátu RRRR-MM. */
    public function scopeInMonth(Builder $query, ?string $month): void
    {
        if ($month && preg_match('/^(\d{4})-(\d{2})$/', $month, $m)) {
            $start = now()->setDate((int) $m[1], (int) $m[2], 1)->startOfDay();
            $query->where('starts_at', '>=', $start)
                ->where('starts_at', '<', $start->copy()->addMonth());
        }
    }

    public function scopeAtLocation(Builder $query, ?string $location): void
    {
        if ($location !== null && $location !== '') {
            $query->where('location', $location);
        }
    }

    public function isPubliclyVisible(): bool
    {
        return $this->published && $this->starts_at->isFuture();
    }

    public function registeredCount(): int
    {
        return $this->registrations_count ?? $this->registrations()->count();
    }

    public function remainingCapacity(): int
    {
        return max(0, $this->capacity - $this->registeredCount());
    }

    public function isFull(): bool
    {
        return $this->remainingCapacity() === 0;
    }

    public function isRegistrationOpen(): bool
    {
        return $this->isPubliclyVisible() && ! $this->isFull();
    }
}
