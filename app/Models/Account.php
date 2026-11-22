<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use MongoDB\Laravel\Eloquent\Model;

class Account extends Model
{
    /** Keys are stored; labels are translated when displayed. */
    public const TYPES = [
        'checking' => 'Checking',
        'savings' => 'Savings',
        'card' => 'Credit card',
        'cash' => 'Cash',
    ];

    protected $connection = 'mongodb';

    protected $fillable = ['name', 'type', 'opening_balance'];

    /** Filled by loadBalance(); not stored. */
    public float $balance = 0.0;

    public int $entries = 0;

    protected function casts(): array
    {
        return ['opening_balance' => 'float'];
    }

    protected static function booted(): void
    {
        // MongoDB has no foreign keys, so the cascade is done here.
        static::deleting(function (Account $account) {
            Transaction::where('account_id', $account->id)->delete();
            Transaction::where('to_account_id', $account->id)->delete();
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

    public function incomingTransfers(): HasMany
    {
        return $this->hasMany(Transaction::class, 'to_account_id');
    }

    /**
     * balance = opening + income − expenses − transfers out + transfers in.
     * Failed transactions never move money, so they are left out.
     */
    public function loadBalance(): static
    {
        $sum = fn (HasMany $relation, string $type) => (float) $relation
            ->where('type', $type)
            ->where('status', '!=', 'failed')
            ->sum('amount');

        $this->balance = round(
            (float) $this->opening_balance
            + $sum($this->transactions(), 'income')
            - $sum($this->transactions(), 'expense')
            - $sum($this->transactions(), 'transfer')
            + $sum($this->incomingTransfers(), 'transfer'),
            2
        );
        $this->entries = $this->transactions()->count() + $this->incomingTransfers()->count();

        return $this;
    }

    public function getTypeLabelAttribute(): string
    {
        return __(self::TYPES[$this->type] ?? ucfirst((string) $this->type));
    }
}
