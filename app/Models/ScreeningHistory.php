<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\ScreeningHistory
 *
 * @property int $id
 * @property int $user_id
 * @property int $screening_id
 * @property string $remark
 * @property string $action
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Screening $screening
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder|ScreeningHistory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ScreeningHistory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ScreeningHistory query()
 * @method static \Illuminate\Database\Eloquent\Builder|ScreeningHistory whereAction($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ScreeningHistory whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ScreeningHistory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ScreeningHistory whereRemark($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ScreeningHistory whereScreeningId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ScreeningHistory whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ScreeningHistory whereUserId($value)
 * @mixin \Eloquent
 */
class ScreeningHistory extends Model
{
    /** @var string */
    protected $table = 'screening_history';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'user',
        'action',
        'remark',
        'user_id',
        'screening_id',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
    ];

    public function user(): User|BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function screening(): Screening|BelongsTo
    {
        return $this->belongsTo(Screening::class, 'screening_id');
    }
}
