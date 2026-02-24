<?php

namespace App\Policies;

use App\Models\Tasks;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TaskPolicy
{
    /**
     * Может ли пользователь просматривать список задач
     */
    public function viewAny(User $user): bool
    {
        return true; 
    }

    /**
     * Может ли пользователь просматривать конкретную задачу
     */
    public function view(User $user, Tasks $tasks): bool
    {
        return $user->id === $tasks->user_id;
    }

    /**
     * Может ли пользователь создавать задачи
     */
    public function create(User $user): bool
    {
        return true; 
    }

    /**
     * Может ли пользователь обновлять задачу
     */
    public function update(User $user, Tasks $tasks): bool
    {
        return $user->id === $tasks->user_id;
    }

    /**
     * Может ли пользователь удалять задачу
     */
    public function delete(User $user, Tasks $tasks): bool
    {
        return $user->id === $tasks->user_id;
    }
}
