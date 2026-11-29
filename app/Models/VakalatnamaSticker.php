<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VakalatnamaSticker extends Model
{

    public const FIRST_PRINT_STATUSES = ['issued', 'ready'];

    protected $fillable = [
        'order_id',
        'user_id',
        'record_number',
        'unique_number',
        'status',
        'print_count',
        'printed_at',
        'printed_by',
        'last_printed_at',
        'last_printed_by',
    ];

    protected $hidden = [
        'unique_number',
    ];

    protected $casts = [
        'print_count'     => 'integer',
        'printed_at'      => 'datetime',
        'last_printed_at' => 'datetime',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(VakalatnamaStickerOrder::class, 'order_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function printer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'printed_by');
    }

    public function lastPrinter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'last_printed_by');
    }

    public function printLogs(): HasMany
    {
        return $this->hasMany(VakalatnamaStickerPrintLog::class, 'sticker_id');
    }

    public function scopeIssued(Builder $query): Builder
    {
        return $query->whereIn('status', self::FIRST_PRINT_STATUSES);
    }

    public function scopeUnprinted(Builder $query): Builder
    {
        return $query->where('print_count', 0);
    }

    public function isPrinted(): bool
    {
        return (int) $this->print_count > 0;
    }

    /**
     * Light check (does NOT need unique_number to be loaded).
     * Safe to use in list views where only a few columns are selected.
     */
    public function isReadyForFirstPrint(): bool
    {
        return in_array($this->status, self::FIRST_PRINT_STATUSES, true)
            && (int) $this->print_count === 0
            && $this->printed_at === null;
    }

    /**
     * Full check (requires unique_number to be loaded).
     */
    public function canPrint(): bool
    {
        return $this->isReadyForFirstPrint()
            && $this->unique_number !== null;
    }
}