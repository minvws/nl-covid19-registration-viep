<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Casts\LowerCast;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Kyslik\ColumnSortable\Sortable;

class Screening extends Model
{
    use Sortable;

    public const PENDING = "pending";
    public const FIRST = "first";
    public const SECOND = "second";
    public const APPROVED = "approved";
    public const REJECTED = "rejected";

    /** @var string */
    protected $table = 'screening';

    /** @var string[] */
    public $sortable = ['email', 'name'];

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'name',
        'email',
        'organisation',
        'status',
        'request_id',
        'request_data',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email' => LowerCast::class,
        'request_data' => 'json',
    ];

    protected array $stateTransitions = [
        Screening::PENDING => [Screening::FIRST, Screening::REJECTED],
        Screening::FIRST => [Screening::SECOND, Screening::REJECTED],
        Screening::SECOND => [Screening::APPROVED, Screening::REJECTED],
        Screening::REJECTED => [Screening::PENDING],
    ];

    public function history(): ScreeningHistory|HasMany
    {
        return $this->hasMany(ScreeningHistory::class, 'screening_id');
    }

    /** Returns true if this screening can move to the given state */
    public function isValidStateTransform(string $newState): bool
    {
        return in_array($newState, $this->stateTransitions[$this->status] ?? []);
    }
}
