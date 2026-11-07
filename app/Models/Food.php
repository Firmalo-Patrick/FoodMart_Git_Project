<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Http\Filters\V1\FoodFilter;
use Illuminate\Database\Eloquent\Builder;

/**
 * A food that belongs to a user (its author).
 */
class Food extends Model
{
    use HasFactory;

    /**
     * Allow these fields to be inserted or updated.
     */
    protected $fillable = [
        'food_name',
        'description',
        'status',
        'user_id',
    ];

    /**
     * The user who created the food.
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Apply URL filters to the food query.
     */
    public function scopeFilter(
        Builder $builder,
        FoodFilter $filters
    ): Builder {
        return $filters->apply($builder);
    }
}
