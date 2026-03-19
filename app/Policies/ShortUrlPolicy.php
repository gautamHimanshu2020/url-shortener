<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\ShortUrl;
use App\Models\User;

class ShortUrlPolicy
{
    /**
     * Only Member, Sales, Manager can create short URLs
     * Admin and SuperAdmin CANNOT create
     */
    public function create(User $user): bool
    {
        return $user->canCreateUrls();
    }

    /**
     * Who can view the list of short URLs
     */
    public function viewAny(User $user): bool
    {
        return true; // All logged-in users can access list (filtered by scope)
    }

    /**
     * Who can view a specific short URL record
     */
    public function view(User $user, ShortUrl $shortUrl): bool
    {
        return match($user->role) {
            Role::SuperAdmin => true,                              // See all
            Role::Admin      => $shortUrl->company_id === $user->company_id, // Own company
            default          => $shortUrl->user_id === $user->id, // Own only
        };
    }
}