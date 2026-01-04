<?php

namespace App\Policies;

use App\Models\Commentaire;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CommentairePolicy
{
    public function create(User $user)
    {
        return $user !== null;
    }

    public function validate(User $user)
    {
        return $user->role === 'admin';
    }

    public function delete(User $user, Commentaire $commentaire)
    {
        return $user->role === 'admin'
            || $user->id === $commentaire->user_id;
    }
    public function update(User $user, Commentaire $commentaire)
    {
        return $user->id === $commentaire->user_id
            && $commentaire->statut === 'en_attente';
    }

}
