<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Equipment extends Model
{
    use HasFactory;

    public const CATEGORIES = [
        'Paddles',
        'Balls',
        'Nets',
        'Shoes',
        'Bags',
        'Apparel',
        'Accessories',
        'Other',
    ];

    public const STATUSES = [
        'available',
        'unavailable',
    ];

    protected $table = 'equipment';

    protected $fillable = [
        'user_id',
        'equipment_name',
        'category',
        'unit_price',
        'description',
        'availability_status',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeForUser(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        $search = trim((string) $search);

        if ($search === '') {
            return $query;
        }

        return $query->where(function (Builder $query) use ($search): void {
            $query->where('equipment_name', 'like', "%{$search}%")
                ->orWhere('category', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
        });
    }

    public function getStatusLabelAttribute(): string
    {
        return ucfirst($this->availability_status);
    }

    public function getFormattedUnitPriceAttribute(): string
    {
        return number_format((float) $this->unit_price, 2);
    }
}
