<?php

namespace App\Services;


use App\Models\Task;
use Illuminate\Database\Eloquent\Collection;


class TaskService
{
    public function getAll(?string $status = null): Collection
    {
        return Task::query()
            ->when($status === 'completed', fn($query) => $query->completed())
            ->when($status === 'pending', fn($query) => $query->pending())
            ->latest()
            ->get();
    }

    public function create(array $data): Task
    {
        return Task::create($data);
    }

    public function update(Task $task, array $data): Task
    {
        $task->update($data);
        return $task;
    }

    public function delete(Task $task): void
    {
        $task->delete();
    }


    public function toggleStatus(Task $task): Task{
        $task->update(['is_completed'=> ! $task->is_completed]);

        return $task;
    }
}
