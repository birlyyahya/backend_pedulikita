<?php

namespace App\Policies;

use App\Models\ArticleCampaigns;
use App\Models\Campaigns;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ArticlePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ArticleCampaigns $articleCampaigns): bool
    {
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user, Campaigns $campaigns): Response
    {
        if($user->role === 'admin' || ($user->role === 'campaigner' && $user->id === $campaigns->user->id)) {
            return Response::allow();
        }
        return Response::deny('You do not own this campaign or you do not have permission.');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Campaigns $campaigns): Response
    {
        if($user->role === 'admin' || ($user->role === 'campaigner' && $user->id === $campaigns->user->id)) {
            return Response::allow();
        }
        return Response::deny('You do not own this campaign or you do not have permission.');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Campaigns $campaigns): Response
    {
         if($user->role === 'admin' || ($user->role === 'campaigner' && $user->id === $campaigns->user->id)) {
            return Response::allow();
        }
        return Response::deny('You do not own this campaign or you do not have permission.');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ArticleCampaigns $articleCampaigns): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ArticleCampaigns $articleCampaigns): bool
    {
        return false;
    }
}
