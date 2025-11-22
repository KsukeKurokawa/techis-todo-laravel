<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Task;

class Taskpolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * 指定されたユーザーのタスクのとき削除可能
     * 
     * @param user $user
     * @param Task $task
     * @return bool
     */
    public function delete(User $user, Task $task)
    {
        return $user->id === $task->user_id;
    }
}
