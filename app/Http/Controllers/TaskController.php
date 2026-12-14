<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::latest()->get();
        $total = $tasks->count();
        $done = $tasks->where('done', true)->count();
        $progress = $total ? round($done / $total * 100) : 0;

        return view('tasks', compact('tasks', 'total', 'done', 'progress'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(['title' => 'required|string|max:120']);
        Task::create($data);

        return back();
    }

    public function toggle(Task $task)
    {
        $task->update(['done' => ! $task->done]);

        return back();
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return back();
    }
}