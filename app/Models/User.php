<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Casts\LowerCast;
use App\Models\Traits\HasAdminCreatedByField;
use App\Models\Traits\HasUuidField;
use App\Role;
use Illuminate\Auth\Authenticatable;
use Illuminate\Auth\MustVerifyEmail;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\Access\Authorizable as AuthorizableContract;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Foundation\Auth\Access\Authorizable;
use MinVWS\AuditLogger\Contracts\LoggableUser;

/**
 * App\Models\User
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
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property bool $active
 * @property array|null $roles
 * @property int|null $created_by
 * @property \Illuminate\Support\Carbon|null $downloaded_at
 * @property string|null $uuid
 * @property array|null $address
 * @property BrbaCredential|null $credentials
 * @property string|null $agbcode
 * @property string|null $ampcode
 * @property string|null $admin_created_by
 * @property string|null $authorized_until
 * @property string|null $last_active_at
 * @property-read User|null $createdBy
 * @property-read \Illuminate\Database\Eloquent\Collection|User[] $createdUsers
 * @property-read int|null $created_users_count
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection|GeneralNotification[] $generalNotifications
 * @property-read \Illuminate\Database\Eloquent\Collection|User[] $users
 * @property-read int|null $users_count
 * @property-read int|null $general_notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\History[] $histories
 * @property-read int|null $histories_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User query()
 * @method static \Illuminate\Database\Eloquent\Builder|User whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereAdminCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereAgbcode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereAmpcode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereAuthorizedUntil($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereDownloadedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereLastActiveAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereLastLoginAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User wherePasswordUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereRoles($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereTwoFactorRecoveryCodes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereTwoFactorSecret($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereUuid($value)
 * @mixin \Eloquent
 */
class User extends AbstractUser implements
    AuthenticatableContract,
    AuthorizableContract,
    CanResetPasswordContract,
    HasAmpCode,
    HasPasswordField,
    LoggableUser
{
    use Authenticatable;
    use Authorizable;
    use CanResetPassword;
    use MustVerifyEmail;
    use HasUuidField;
    use HasAdminCreatedByField;
    use HasFactory;

    /**
      * The QR prefix for QR codes generated for users of this class
      */
    protected const QR_PREFIX = "VIEP";

    protected const CREDENTIAL_CLASS = Credential::class;

    /**
     * @var string
     */
    protected $primaryKey = "id";
    protected $keyType = 'string';

    /**
     * @var string
     */
    protected $table = 'users';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'roles',
        'ampcode',
        'downloaded_at',
    ];

    /** @var string[] */
    public $sortable = ['email', 'name'];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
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
        'active_until' => 'datetime'
    ];

    public static $availableRoles = [
        Role::ADMIN,
        Role::BRBA_PASSWORD_RESET,
        Role::BRBA_USER_MANAGEMENT,
        Role::VIEP_USER_MANAGEMENT,
        Role::GENERAL_NOTIFICATIONS_MANAGEMENT,
        Role::SCREENING,
    ];

    public function credentials(): HasOne
    {
        return $this->hasOne(Credential::class, 'user_id');
    }

    public function generalNotifications(): BelongsToMany
    {
        return $this->belongsToMany(GeneralNotification::class);
    }

    /**
     * @return History|MorphMany
     */
    public function histories(): History|MorphMany
    {
        return $this->morphMany(History::class, 'historable');
    }

    public function getAuditId(): string
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @return array<string>
     */
    public function getRoles(): array
    {
        return $this->roles ?? [];
    }

    public function getEmail(): string
    {
        return $this->email;
    }
}
