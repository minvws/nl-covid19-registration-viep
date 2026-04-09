<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Traits\Encrypted;
use App\Models\Traits\HasUuid;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * App\Models\BrbaCredential
 *
 * Represents an credentials entry from which we can generate PDFs
 *
 * @mixin \Eloquent
 * @property string $id
 * @property string $amp_code
 * @property string $twofa_url
 * @property string $password
 * @property int|null $user_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @method static Builder|Credential newModelQuery()
 * @method static Builder|Credential newQuery()
 * @method static Builder|Credential query()
 * @method static Builder|Credential wheretwofaUrl($value)
 * @method static Builder|Credential whereAmpCode($value)
 * @method static Builder|Credential whereCreatedAt($value)
 * @method static Builder|Credential whereId($value)
 * @method static Builder|Credential wherePassword($value)
 * @method static Builder|Credential whereUpdatedAt($value)
 * @method static Builder|Credential whereUserId($value)
 * @method static Builder|BrbaCredential whereTwofaUrl($value)
 */
class BrbaCredential extends Model
{
    use HasUuid;
    use Encrypted;

    /**
     * @var string
     */
    protected $table = 'brba_credentials';

    /**
     * @var string
     */
    protected $primaryKey = "id";

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'amp_code',
        'twofa_url',
        'password',
        'user_id',
    ];

    /**
     * The attributes that are encrypted
     *
     * @var array
     */
    protected $encrypted = [
        'amp_code',
        'twofa_url',
        'password',
    ];
}
