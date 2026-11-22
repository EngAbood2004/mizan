<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use MongoDB\Laravel\Eloquent\Model;

class Category extends Model
{
    public const KINDS = ['income', 'expense'];

    /** Starter set created for every new user: [name, kind, colour]. */
    public const DEFAULTS = [
        ['Salary', 'income', '#059669'],
        ['Freelance', 'income', '#0d9488'],
        ['Groceries', 'expense', '#f59e0b'],
        ['Dining', 'expense', '#ef4444'],
        ['Transport', 'expense', '#3b82f6'],
        ['Housing', 'expense', '#8b5cf6'],
        ['Utilities', 'expense', '#06b6d4'],
        ['Health', 'expense', '#ec4899'],
        ['Entertainment', 'expense', '#f97316'],
        ['Shopping', 'expense', '#64748b'],
    ];

    protected $connection = 'mongodb';

    protected $fillable = ['name', 'kind', 'color'];

    protected static function booted(): void
    {
        // Deleting a category keeps its transactions, just uncategorised.
        static::deleting(function (Category $category) {
            Transaction::where('category_id', $category->id)->update(['category_id' => null]);
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /** Names are created in the language the user is using right now. */
    public static function seedDefaultsFor(User $user, bool $translate = true): void
    {
        foreach (self::DEFAULTS as [$name, $kind, $color]) {
            $user->categories()->firstOrCreate(
                ['name' => $translate ? __($name) : $name],
                ['kind' => $kind, 'color' => $color],
            );
        }
    }
}
