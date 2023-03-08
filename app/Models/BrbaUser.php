<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Casts\LowerCast;
use App\Models\Traits\HasUuidField;
use App\Role;
use App\Services\Api\ApiServiceInterface;
use Illuminate\Auth\Authenticatable;
use Illuminate\Auth\MustVerifyEmail;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\Access\Authorizable as AuthorizableContract;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Foundation\Auth\Access\Authorizable;
use MinVWS\Logging\Laravel\Contracts\LoggableUser;

/**
 * App\Models\BrbaUser
 *
 * @property string $id
 * @property string $name
 * @property mixed|string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string|null $password_updated_at
 * @property \Illuminate\Support\Carbon|null $last_login_at
 * @property string $password
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $agbcode
 * @property object|null $organisation
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property bool $active
 * @property array|null $roles
 * @property int|null $created_by
 * @property \Illuminate\Support\Carbon|null $downloaded_at
 * @property string|null $uuid
 * @property array|null $address
 * @property string|null $ampcode
 * @property string|null $admin_created_by
 * @property string|null $authorized_until
 * @property string|null $last_active_at
 * @property bool $screening_success
 * @property \Illuminate\Support\Carbon|null $screen_completed_at
 * @property bool $synced_to_frontend
 * @property-read BrbaUser|null $createdBy
 * @property-read \Illuminate\Database\Eloquent\Collection|BrbaUser[] $createdUsers
 * @property-read int|null $created_users_count
 * @property-read \App\Models\BrbaCredential $credentials
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection|BrbaUser[] $users
 * @property-read int|null $users_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\History[] $histories
 * @property-read int|null $histories_count
 * @method static \Illuminate\Database\Eloquent\Builder|BrbaUser newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BrbaUser newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BrbaUser query()
 * @method static Builder|AbstractUser sortable($defaultParameters = null)
 * @method static \Illuminate\Database\Eloquent\Builder|BrbaUser whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BrbaUser whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BrbaUser whereAdminCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BrbaUser whereAgbcode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BrbaUser whereAmpcode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BrbaUser whereAuthorizedUntil($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BrbaUser whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BrbaUser whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BrbaUser whereDownloadedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BrbaUser whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BrbaUser whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BrbaUser whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BrbaUser whereLastActiveAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BrbaUser whereLastLoginAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BrbaUser whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BrbaUser wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BrbaUser wherePasswordUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BrbaUser whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BrbaUser whereRoles($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BrbaUser whereScreenCompletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BrbaUser whereScreeningSuccess($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BrbaUser whereSyncedToFrontend($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BrbaUser whereTwoFactorRecoveryCodes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BrbaUser whereTwoFactorSecret($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BrbaUser whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BrbaUser whereUuid($value)
 * @mixin \Eloquent
 */
class BrbaUser extends AbstractUser implements
    AuthenticatableContract,
    AuthorizableContract,
    CanResetPasswordContract,
    HasAmpCode,
    LoggableUser
{
    use Authenticatable;
    use Authorizable;
    use CanResetPassword;
    use MustVerifyEmail;
    use HasUuidField;

    /**
      * The QR prefix for QR codes generated for users of this class
      */
    protected const QR_PREFIX = "BRBA";

    protected const CREDENTIAL_CLASS = BrbaCredential::class;

    /**
     * @var string
     */
    protected $primaryKey = "id";
    protected $keyType = 'string';

    /**
     * @var string
     */
    protected $table = 'brba_users';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'name',
        'email',
        'roles',
        'agbcode',
        'active',
        'ampcode',
        'downloaded_at',
        'screening_success',
        'screen_completed_at',
        'synced_to_frontend',
    ];

    /** @var string[] */
    public $sortable = ['email', 'name'];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'last_login_at' => 'datetime',
        'email_verified_at' => 'datetime',
        'email' => LowerCast::class,
        'roles' => 'json',
        'features' => 'json',
        'address' => 'json',
        'active' => 'boolean',
        'downloaded_at' => 'datetime',
        'active_until' => 'datetime',
        'screening_success' => 'boolean',
        'screen_completed_at' => 'datetime',
        'synced_to_frontend' => 'boolean',
    ];

    public static $availableRoles = [
        Role::ADMIN,
        Role::AUDITOR,
    ];

    public function credentials(): HasOne
    {
        return $this->hasOne(BrbaCredential::class, 'user_id');
    }

    /**
     * @return History|MorphMany
     */
    public function histories(): History|MorphMany
    {
        return $this->morphMany(History::class, 'historable');
    }

    public function getOrganisationAttribute(): object|null
    {
        if ($this->agbcode) {
            /** @var ApiServiceInterface $apiService */
            $apiService = \App::make(ApiServiceInterface::class);
            return $apiService->getOrganisation($this->agbcode);
        } else {
            return null;
        }
    }

    /**
     * Get the user's two factor authentication recovery codes.
     *
     * @return array
     */
    public function recoveryCodes()
    {
        if ($this->two_factor_recovery_codes === null) {
            return [];
        }

        return json_decode(decrypt($this->two_factor_recovery_codes), true);
    }
}
