<?php

namespace App\Http\Controllers;

use App\Http\Requests\IndexTaskRequest;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\ToggleTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use App\Services\TaskService;



class TaskController extends Controller
{

public function __construct(
    private TaskService $taskService
){}

public function index(IndexTaskRequest $request){
    $status=$request->validated('status');
    $tasks=$this->taskService->getAll($status);
    return view('tasks.index',compact('tasks', 'status'));
}

    public function create()
    {
        return view('tasks.create');
    }


    public function store(StoreTaskRequest $request)
    {
      
       $this->taskService->create($request->validated());

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Tapşrıq əlavə olundu');
    }

    public function edit(Task $task){
        return view('tasks.edit', compact('task'));
    }

    public function update(UpdateTaskRequest $request, Task $task){
        $this->taskService->update($task, $request->validated());

        return redirect()
        ->route('tasks.index')
        ->with('success', 'Tapşırıq yeniləndi');
    }

    public function destroy(Task $task){
        $this->taskService->delete($task);


        return redirect()
        ->route('tasks.index')
        ->with('success','Tapşırıq silindi.');
    }

    public function toggle(ToggleTaskRequest $request,Task $task){
        $this->taskService->toggleStatus($task);

        return back()->with(
            'success',
            $task->is_completed ? 'Tapşırıq tamamlandı.' : 'Tapşırıq yenidən gözləyir.'
        );
    }
}
