<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\Review;
use App\Models\User;

class ReviewPolicy
{
    public function create(User $user, Review $review, Booking $booking): bool
    {
        return $booking->user_id === $user->id && $booking->status === 'done';
    }
}
