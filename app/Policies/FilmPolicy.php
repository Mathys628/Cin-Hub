<?php

namespace App\Policies;

use App\Models\Film;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class FilmPolicy
{
    use HandlesAuthorization;

    /**
     * Tous les utilisateurs (même anonymes) peuvent voir la liste
     */
    public function viewAny(?User $user): bool
    {
        return true;
    }

    /**
     * Seuls les utilisateurs connectés peuvent voir un film
     */
    public function view(?User $user, Film $film): bool
    {
        return $user !== null;
    }

    /**
     * Ajouter un film : uniquement gestionnaire ou admin
     */
    public function create(User $user): bool
    {
        return in_array($user->role, ['gestionnaire', 'admin']);
    }

    /**
     * Modifier un film : uniquement gestionnaire ou admin
     */
    public function update(User $user, Film $film): bool
    {
        return in_array($user->role, ['gestionnaire', 'admin']);
    }

    /**
     * Supprimer un film : uniquement gestionnaire ou admin
     */
    public function delete(User $user, Film $film): bool
    {
        return in_array($user->role, ['gestionnaire', 'admin']);
    }
}
