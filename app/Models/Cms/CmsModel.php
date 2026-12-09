<?php

namespace App\Models\Cms;

use App\Services\CmsCacheService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

abstract class CmsModel extends Model
{
    protected $guarded = [
        'id',
        'created_at',
        'updated_at',
    ];

    protected static function booted(): void
    {
        static::saved(function (Model $model) {
            static::invalidateCmsCache($model);
        });

        static::deleted(function (Model $model) {
            static::invalidateCmsCache($model);
        });
    }

    protected static function invalidateCmsCache(Model $model): void
    {
        $invalidate = function () use ($model) {
            app(CmsCacheService::class)
                ->forgetForModel($model);
        };

        DB::afterCommit($invalidate);
    }
}
