<?php

namespace App\Services;


use App\Models\Task;
use Illuminate\Database\Eloquent\Collection;


class TaskService
{
    public function getAll(): Collection
    {
        return Task::latest()->get();
    }

    public function create(array $data): Task
    {
        return Task::create($data);
    }
}
