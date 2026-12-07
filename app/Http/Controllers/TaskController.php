<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Services\TaskService;


class TaskController extends Controller
{

public function __construct(
    private TaskService $taskService
){}

public function index(){
    $tasks=$this->taskService->getAll();
    return view('tasks.index',compact('tasks'));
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
}
