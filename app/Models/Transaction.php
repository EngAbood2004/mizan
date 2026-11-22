<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use MongoDB\Laravel\Eloquent\Model;

class Transaction extends Model
{
    public const TYPES = ['income', 'expense', 'transfer'];

    public const STATUSES = ['completed', 'pending', 'failed'];

    /** Keys are stored; labels are translated when displayed. */
    public const TYPE_LABELS = ['income' => 'Income', 'expense' => 'Spending', 'transfer' => 'Transfer'];

    public const STATUS_LABELS = ['completed' => 'Completed', 'pending' => 'Pending', 'failed' => 'Failed'];

    public const CHANNELS = [
        'card' => 'Card',
        'bank_transfer' => 'Bank transfer',
        'cash' => 'Cash',
        'online' => 'Online',
    ];

    protected $connection = 'mongodb';

    protected $fillable = [
        'account_id', 'to_account_id', 'category_id', 'type', 'amount',
        'merchant', 'channel', 'status', 'occurred_on', 'note',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'float',     // stored as a number so MongoDB can sum it
            'occurred_on' => 'date', // stored as a real BSON date
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Transaction $transaction) {
            $transaction->reference ??= 'TRX-'.strtoupper(Str::random(8));
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    public function toAccount(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'to_account_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getChannelLabelAttribute(): string
    {
        return __(self::CHANNELS[$this->channel] ?? (string) $this->channel);
    }

    public function getTypeLabelAttribute(): string
    {
        return __(self::TYPE_LABELS[$this->type] ?? (string) $this->type);
    }

    public function getStatusLabelAttribute(): string
    {
        return __(self::STATUS_LABELS[$this->status] ?? (string) $this->status);
    }

    /** Apply the list / export filters. Keys that are missing or empty are ignored. */
    public function scopeFilter(Builder $query, array $f): Builder
    {
        return $query
            ->when($f['type'] ?? null, fn ($q, $v) => $q->where('type', $v))
            ->when($f['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
            ->when($f['category'] ?? null, fn ($q, $v) => $q->where('category_id', $v))
            ->when($f['account'] ?? null, fn ($q, $v) => $q->where(
                fn ($q) => $q->where('account_id', $v)->orWhere('to_account_id', $v)
            ))
            ->when($f['from'] ?? null, fn ($q, $v) => $q->where('occurred_on', '>=', Carbon::parse($v)->startOfDay()))
            ->when($f['to'] ?? null, fn ($q, $v) => $q->where('occurred_on', '<=', Carbon::parse($v)->endOfDay()))
            ->when($f['q'] ?? null, fn ($q, $v) => $q->where(
                fn ($q) => $q->where('merchant', 'like', "%{$v}%")->orWhere('reference', 'like', "%{$v}%")
            ));
    }
}
