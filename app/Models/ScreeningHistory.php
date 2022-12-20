<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
