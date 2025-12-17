<?php

namespace App\Policies;

use App\Models\Screen;
use App\Models\User;

class ScreenPolicy
{
    /**
     * View any screens (index / listing)
     */
    public function viewAny(User $user): bool
    {
        // Admin can view all screens
        if ($user->hasRole('admin')) {
            return true;
        }

        // Staff can view screen list (filtered at query level)
        return $user->hasRole('staff');
    }

    /**
     * View a specific screen
     */
    public function view(User $user, Screen $screen): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        if ($user->hasRole('staff')) {
            return $user->assignedScreen?->screen_id === $screen->id;
        }

        return false;
    }

    /**
     * Create screen
     */
    public function create(User $user): bool
    {
        return $user->hasRole('admin');
    }

    /**
     * Update screen
     */
    public function update(User $user, Screen $screen): bool
    {
        return $user->hasRole('admin');
    }

    /**
     * Delete screen
     */
    public function delete(User $user, Screen $screen): bool
    {
        return $user->hasRole('admin');
    }

    /**
     * Manage seat layout for a screen
     * (important for your project)
     */
    public function manageSeatLayout(User $user, Screen $screen): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        if ($user->hasRole('staff')) {
            return $user->assignedScreen?->screen_id === $screen->id;
        }

        return false;
    }
}
