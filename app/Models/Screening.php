<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Casts\LowerCast;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Kyslik\ColumnSortable\Sortable;

/**
 * App\Models\Screening
 *
 * @property int $id
 * @property string $name
 * @property mixed|string $email
 * @property string $organisation
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $request_id
 * @property array|null $request_data
 * @property array|null $response_data
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\ScreeningHistory[] $history
 * @property-read int|null $history_count
 * @method static \Illuminate\Database\Eloquent\Builder|Screening newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Screening newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Screening query()
 * @method static \Illuminate\Database\Eloquent\Builder|Screening sortable($defaultParameters = null)
 * @method static \Illuminate\Database\Eloquent\Builder|Screening whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Screening whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Screening whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Screening whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Screening whereOrganisation($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Screening whereRequestData($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Screening whereRequestId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Screening whereResponseData($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Screening whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Screening whereUpdatedAt($value)
 * @mixin \Eloquent
 */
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
        'response_data' => 'json',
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
