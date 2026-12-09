<?php

namespace App\Models\Cms;

use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommitteeMember extends CmsModel
{
    protected $table = 'committee_members';

    protected $fillable = [
        'committee_term_id',
        'user_id',
        'designation_id',
        'sort_order',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'committee_term_id' => 'integer',
            'user_id' => 'integer',
            'designation_id' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function term(): BelongsTo
    {
        return $this->belongsTo(
            CommitteeTerm::class,
            'committee_term_id'
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'user_id'
        );
    }

    public function designation(): BelongsTo
    {
        return $this->belongsTo(
            CommitteeDesignation::class,
            'designation_id'
        );
    }
}
