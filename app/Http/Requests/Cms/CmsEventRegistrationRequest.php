<?php

namespace App\Models\Cms;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CmsEventRegistration extends CmsModel
{
    public const STATUS_PENDING_PAYMENT      = 'pending_payment';
    public const STATUS_PENDING_VERIFICATION = 'pending_verification';
    public const STATUS_CONFIRMED            = 'confirmed';

    protected $table = 'cms_event_registrations';

    protected $fillable = [
        'event_id',
        'user_id',
        'registration_no',
        'token',
        'full_name',
        'membership_id',
        'mobile',
        'email',
        'address',
        'terms',
        'fee_amount',
        'status',
        'confirmed_at',
        'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'terms'        => 'boolean',
            'fee_amount'   => 'decimal:2',
            'confirmed_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'token';
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(CmsEvent::class, 'event_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'event_reg_id');
    }

    public function isConfirmed(): bool
    {
        return $this->status === self::STATUS_CONFIRMED;
    }
}