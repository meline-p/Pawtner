<?php

namespace App\Policies;

use App\Models\Animal;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class AnimalPolicy
{
    public function viewAny(User $user): bool
    {
        // Tout le monde peut voir la liste, la restriction se fait côté query
        return true;
    }

    public function view(User $user, Animal $animal): bool
    {
        // Adoptants ne voient que les animaux disponibles
        if (in_array('ROLE_USER', $user->roles)) {
            return $animal->status === 'available';
        }

        // Refuge ou particulier voient uniquement leurs propres animaux
        if (in_array('ROLE_REFUGE', $user->roles) || in_array('ROLE_PARTICULIER', $user->roles)) {
            return $user->id === $animal->user_id;
        }

        // Admin voit tout
        if (in_array('ROLE_ADMIN', $user->roles)) {
            return true;
        }

        // Par défaut, accès refusé
        return false;
    }


    public function create(User $user): bool
    {
        return in_array('ROLE_REFUGE', $user->roles) || in_array('ROLE_PARTICULIER', $user->roles) || in_array('ROLE_ADMIN', $user->roles);
    }

    public function update(User $user, Animal $animal): bool
    {
        return $user->id === $animal->user_id || in_array('ROLE_ADMIN', $user->roles);
    }

    public function delete(User $user, Animal $animal): bool
    {
        return $user->id === $animal->user_id || in_array('ROLE_ADMIN', $user->roles);
    }

    public function restore(User $user, Animal $animal): bool
    {
        return $user->id === $animal->user_id || in_array('ROLE_ADMIN', $user->roles);
    }

    public function forceDelete(User $user, Animal $animal): bool
    {
        return false;
    }
}
