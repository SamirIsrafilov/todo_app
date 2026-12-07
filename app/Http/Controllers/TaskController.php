<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    public function create()
    {
        return view('tasks.create');
    }


    public function store(Request $request)
    {
        $validted = $request->validate(
            [
                'title' => 'required|string|max:255',
                'description' => 'nullable|string|max:1000',
            ],
            [
                'title.required' => 'Başlıq mütləq daxil edilməlidir.',
                'title.max' => 'Başlıq 255 simvoldan çox ola bilməz.',
                'description.max' => 'Təsvir 1000 simvoldan çox ola bilməz.'
            ]

        );

        Task::create($validted);

        return redirect()
            ->route('tasks.create')
            ->with('success', 'Tapşrıq əlavə olundu');
    }
}
