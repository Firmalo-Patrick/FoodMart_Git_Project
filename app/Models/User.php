<?php

namespace App\Models;

use App\Models\Food;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;
use App\Http\Filters\V1\QueryFilter;
use Illuminate\Database\Eloquent\Builder;

class User extends Authenticatable implements JWTSubject
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Foods written by this user.
     */
    public function products()
    {
        return $this->hasMany(Food::class, 'user_id');
    }

    /**
     * JWT subject identifier.
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Custom JWT claims.
     */
    public function getJWTCustomClaims(): array
    {
        return [];
    }

    /**
     * Query scope: user::filter($filters) applies the filters sent in the URL.
     */
    Public function scopeFilter(Builder $builder, QueryFilter $filter): Builder
    {
        return $filters->apply($builder);
    }
}
