<?php

namespace App\Policies;

use App\Models\User;

class BookingPolicy
{
    public function isAdmin(User $user)
    {
        return $user->is_admin;
    }
}
