<?php

declare(strict_types=1);

namespace App;

/**
 * Class that defines roles for users to restrict functionality.
 *
 * @package App
 */
final class Role
{
    // Administrator users, they are allowed access to every role
    public const ADMIN = "ADMIN";

    // Users that can manage VIEP users
    public const VIEP_USER_MANAGEMENT = "VIEP_USER_MANAGEMENT";

    // Users that can manage BRBA users
    public const BRBA_USER_MANAGEMENT = "BRBA_USER_MANAGEMENT";

    // Users that can do BRBA password resets
    public const BRBA_PASSWORD_RESET = "BRBA_PASSWORD_RESET";

    // Users that can upload check HPK codes
    public const HPK_CODE_MANAGEMENT = "HPK_CODE_MANAGEMENT";

    // Users that can manage General Notifications
    public const GENERAL_NOTIFICATIONS_MANAGEMENT = "GENERAL_NOTIFICATIONS_MANAGEMENT";

    // Users that can do screening
    public const SCREENING = "SCREENING";

    // Users that can only read data, not write
    public const READONLY = "READONLY";

    // Users that can do BRBA audits
    public const AUDITOR = 'BRBA_AUDITOR';

    /**
     * @var string[] List of all roles for easy filtering
     */
    public static $mapping = [
        Role::ADMIN,
        Role::BRBA_USER_MANAGEMENT,
        Role::BRBA_PASSWORD_RESET,
        Role::VIEP_USER_MANAGEMENT,
        Role::HPK_CODE_MANAGEMENT,
        Role::GENERAL_NOTIFICATIONS_MANAGEMENT,
        Role::SCREENING,
        Role::AUDITOR,
    ];

    /**
     * @var string[] List of all roles that are supporting and must be accompanied by at least one non-supporting role
     */
    public static $supportingRoles = [
        Role::BRBA_PASSWORD_RESET,
        Role::READONLY
    ];

    /**
     * Fetches roles based on the HTML names. $roles in this case is taken directly from the HTTP request.
     *
     * @param array $roles
     * @return array
     */
    public static function parseFromRequest(array $roles): array
    {
        $out = [];

        foreach (self::$mapping as $v) {
            if (in_array($v, $roles)) {
                $out[] = $v;
            }
        }

        return $out;
    }

    public static function getSupportingRoles(): array
    {
        return self::$supportingRoles;
    }

    public static function isSupportingRole(string $role): bool
    {
        return in_array($role, self::$supportingRoles);
    }
}
