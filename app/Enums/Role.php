<?php

namespace App\Enums;

enum Role: string
{
    case SuperAdmin = 'superadmin';
    case Admin      = 'admin';
    case Member     = 'member';
    case Sales      = 'sales';
    case Manager    = 'manager';

    public function label(): string
    {
        return match($this) {
            Role::SuperAdmin => 'Super Admin',
            Role::Admin      => 'Admin',
            Role::Member     => 'Member',
            Role::Sales      => 'Sales',
            Role::Manager    => 'Manager',
        };
    }

    /**
     * Roles that CAN create short URLs
     */
    public static function canCreateUrls(): array
    {
        return [self::Member, self::Sales, self::Manager];
    }

    /**
     * Roles that can be invited by Admin
     */
    public static function invitableByAdmin(): array
    {
        return [self::Member, self::Sales, self::Manager];
    }
}