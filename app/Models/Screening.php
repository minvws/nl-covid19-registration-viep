<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Casts\LowerCast;
use App\Services\Kvk\KvkClientInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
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
 * @property array|null $field_checks
 * @property array|null $todo_checks
 * @property mixed|null $response_data
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\History[] $histories
 * @property-read int|null $histories_count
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

    public const NEW = "new";
    public const FIRST = "first";
    public const SECOND = "second";
    public const APPROVED = "approved";
    public const REJECTED = "rejected";
    public const RESCREEN = "rescreen";

    /** @var string */
    protected $table = 'screening';

    /** @var string[] */
    public $sortable = ['email', 'name', 'status', 'organisation', 'created_at', 'updated_at'];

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
        'field_checks' => 'json',
        'todo_checks' => 'json',
    ];

    protected array $stateTransitions = [
        Screening::NEW => [Screening::FIRST, Screening::REJECTED],
        Screening::FIRST => [Screening::SECOND, Screening::REJECTED],
        Screening::SECOND => [Screening::APPROVED, Screening::REJECTED, Screening::FIRST],
        Screening::REJECTED => [Screening::NEW],
        Screening::RESCREEN => [Screening::FIRST, Screening::REJECTED],
    ];

    public function allChecksPassed(): bool
    {
        if ($this->field_checks === null) {
            return false;
        }

        // Check the todo fields
        foreach ($this->todo_checks ?? [] as $field) {
            if ($field === '0') {
                return false;
            }
        }

        $fields = $this->field_checks;

        $passed = true;
        array_walk_recursive($fields, function ($value) use (&$passed) {
            if ($value != 'not_checked' && $value != 'accept') {
                $passed = false;
            }
        });

        return $passed;
    }

    /**
     * @return History|MorphMany
     */
    public function histories(): History|MorphMany
    {
        return $this->morphMany(History::class, 'historable');
    }

    /** Returns true if this screening can move to the given state */
    public function isValidStateTransform(string $newState): bool
    {
        return in_array($newState, $this->stateTransitions[$this->status] ?? []);
    }

    /**
     * Add KVK Info if it is not set
     *
     * @return void
     */
    public function addKvkInfo(): void
    {
        $enrichedOrganisations = [];
        foreach (data_get($this->request_data, 'organisations') as $organisation) {
            if (
                data_get($organisation, 'kvk_info') !== null &&
                data_get($organisation['kvk_info'], 'branches') !== null
            ) {
                $enrichedOrganisations[] = $organisation;
                continue;
            }

            $organisation['kvk_info'] = resolve(KvkClientInterface::class)
                ->getProfile($organisation['commerce_number'], true) ?? [];
            $enrichedOrganisations[] = $organisation;
        }

        $newRequestData = $this->request_data;
        $newRequestData['organisations'] = $enrichedOrganisations;
        $this->request_data = $newRequestData;
    }

    /**
     * Remove all KVK Info when screening is completed
     *
     * @return void
     */
    public function removeKvkInfo(): void
    {
        $cleanedOrganisations = [];
        foreach (data_get($this->request_data, 'organisations', []) as $organisation) {
            $organisation['kvk_info'] = null;
            $cleanedOrganisations[] = $organisation;
        }

        $newRequestData = $this->request_data;
        $newRequestData['organisations'] = $cleanedOrganisations;
        $this->request_data = $newRequestData;
    }
}
