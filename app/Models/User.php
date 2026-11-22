<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;
use MongoDB\Laravel\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use Notifiable;

    protected $connection = 'mongodb';

    protected $fillable = ['name', 'email', 'password', 'monthly_limit', 'locale'];

    protected $hidden = ['password', 'remember_token'];

    // MongoDB has no column defaults, so defaults live on the model.
    protected $attributes = ['monthly_limit' => 3000.0];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'monthly_limit' => 'float',
        ];
    }

    public function accounts(): HasMany
    {
        return $this->hasMany(Account::class);
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
