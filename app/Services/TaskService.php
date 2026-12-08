<?php

namespace App\Services;


use App\Models\Task;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;


class TaskService




{
    public function paginate(array $filters, int $perPage = 10): LengthAwarePaginator
    {

        $status = $filters['status'] ?? null;
        $search = $filters['search'] ?? null;
        $sort = $filters['sort'] ?? 'newest';



        return Task::query()
            ->when($status === 'completed', fn($query) => $query->completed())
            ->when($status === 'pending', fn($query) => $query->pending())
            ->when(filled($search), function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when(
                $sort === 'oldest',
                fn($query) => $query->oldest(),
                fn($query) => $query->latest()
            )
            ->paginate($perPage)
            ->withQueryString();
    }

    public function getCounts(): array
    {
        return [
            'all' => Task::count(),
            'completed' => Task::completed()->count(),
            'pending' => Task::pending()->count(),
        ];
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


    public function toggleStatus(Task $task): Task
    {
        $task->update(['is_completed' => ! $task->is_completed]);

        return $task;
    }
}
