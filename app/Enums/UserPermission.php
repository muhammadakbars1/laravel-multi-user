<?php

namespace App\Enums;

enum UserPermission: string
{
    case ViewDashboard = 'view dashboard';
    case ManageUsers = 'manage users';
    case ManageRoles = 'manage roles';
    case ManageContents = 'manage contents';
    case PublishContents = 'publish contents';
    case ViewPublicContents = 'view public contents';
    case UpdateProfile = 'update profile';

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_map(fn (self $permission): string => $permission->value, self::cases());
    }
}
