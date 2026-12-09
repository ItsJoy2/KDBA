<?php

namespace App\Models\Cms;

use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CmsEventRegistration extends CmsModel
{
    protected $table = 'cms_event_registrations';

    protected $fillable = [
        'event_id',
        'user_id',
        'registration_no',
        'token',
        'fee_amount',
        'status',
        'remarks',
        'rejection_reason',
        'registered_at',
        'confirmed_at',
    ];

    protected function casts(): array
    {
        return [
            'event_id' => 'integer',
            'user_id' => 'integer',
            'fee_amount' => 'decimal:2',
            'registered_at' => 'datetime',
            'confirmed_at' => 'datetime',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(CmsEvent::class, 'event_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
