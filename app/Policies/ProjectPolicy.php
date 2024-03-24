<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProjectPolicy
{
    use HandlesAuthorization;

    /**
     * Create a new policy instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    # Services

    private function isOwner(User $user)
    {
        return $user->isOwner();
    }

    private function isLinked(User $user, Project $project)
    {
        return $project->users()->where('users.id', $user->id)->exists();
    }

    private function isLinkedOwner(User $user, Project $project) {
        return $user->id === $project->user_id;
    }

    private function isAdmin(User $user, Project $project) {
        return $this->isLinkedOwner($user, $project) || ($user->isAdmin() && $this->isLinked($user, $project));
    }

    # Project

    public function view(User $user, Project $project) {
        if ($this->isLinkedOwner($user, $project) || $this->isLinked($user, $project)) {
            return true;
        }

        return false;
    }

    public function create(User $user)
    {
        return $this->isOwner($user);
    }

    public function getAll(User $user)
    {
        return $this->isOwner($user);
    }

    public function destroy(User $user, Project $project)
    {
        return $this->isLinkedOwner($user, $project);
    }

    public function update(User $user, Project $project)
    {
        return $this->isLinkedOwner($user, $project);
    }

    # Tariff

    public function tariffs(User $user)
    {
        return $this->isOwner($user);
    }

    # Table

    public function createTable(User $user, Project $project) {
        return $this->isAdmin($user, $project);
    }

    public function deleteTable(User $user, Project $project) {
        return $this->isAdmin($user, $project);
    }

    public function updateTable(User $user, Project $project) {
        return $this->isAdmin($user, $project);
    }

    # Menu

    public function createMenu(User $user, Project $project) {
        return $this->isAdmin($user, $project);
    }

    public function deleteMenu(User $user, Project $project) {
        return $this->isAdmin($user, $project);
    }

    public function updateMenu(User $user, Project $project) {
        return $this->isAdmin($user, $project);
    }

    # Order

    public function deleteOrder(User $user, Project $project) {
        return $this->isAdmin($user, $project);
    }

    public function reverseOrder(User $user, Project $project) {
        return $this->isAdmin($user, $project);
    }

    # Dishe

    public function createDishe(User $user, Project $project) {
        return $this->isAdmin($user, $project);
    }

    public function destroyDishe(User $user, Project $project) {
        return $this->isAdmin($user, $project);
    }

    public function updateDishe(User $user, Project $project) {
        return $this->isAdmin($user, $project);
    }

    # Category

    public function createCategory(User $user, Project $project) {
        return $this->isAdmin($user, $project);
    }

    public function deleteCategory(User $user, Project $project) {
        return $this->isAdmin($user, $project);
    }

    public function updateCategory(User $user, Project $project) {
        return $this->isAdmin($user, $project);
    }

    # Modifier

    public function createModifier(User $user, Project $project) {
        return $this->isAdmin($user, $project);
    }

    public function deleteModifier(User $user, Project $project) {
        return $this->isAdmin($user, $project);
    }

    public function updateModifier(User $user, Project $project) {
        return $this->isAdmin($user, $project);
    }

    # Invite

    public function getInvite(User $user, Project $project) {
        return $this->isAdmin($user, $project);
    }

    public function getInvites(User $user, Project $project) {
        return $this->isAdmin($user, $project);
    }

    public function createInvite(User $user, Project $project) {
        return $this->isAdmin($user, $project);
    }

    public function deleteInvite(User $user, Project $project) {
        if ($user->role === USER::OWNER) {
            return $this->isLinkedOwner($user, $project);
        }

        if ($user->role === USER::ADMIN) {
            return $this->isLinked($user, $project) && request()->invite->type === USER::USER;
        }

        return false;
    }

    # Employee

    public function getEmployee(User $user, Project $project) {
        if ($user->id === request()->user->id) {
            return true;
        }

        if ($user->role === USER::ADMIN) {
            return $this->isLinked($user, $project) && request()->user->role === USER::USER;
        }

        if ($user->role === USER::OWNER) {
            return $this->isLinkedOwner($user, $project);
        }

        return false;
    }

    public function getEmployees(User $user, Project $project) {
        return $this->view($user, $project);
    }

    public function deleteEmployee(User $user, Project $project) {
        if ($user->role === USER::ADMIN) {
            return $this->isLinked($user, $project) && request()->user->role === USER::USER;
        }

        if ($user->role === USER::OWNER) {
            return $this->isLinkedOwner($user, $project);
        }

        return false;
    }

    public function updateEmployee(User $user, Project $project) {
        if ($user->id === request()->user->id) {
            return true;
        }

        if ($user->role === USER::ADMIN) {
            return $this->isLinked($user, $project) && request()->user->role === USER::USER;
        }

        if ($user->role === USER::OWNER) {
            return $this->isLinkedOwner($user, $project);
        }

        return false;
    }
}
