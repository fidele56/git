<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $tasks = $request->user()->tasks()->latest()->get();
        $total = $tasks->count();
        $done = $tasks->where('done', true)->count();
        $progress = $total ? (int) round($done / $total * 100) : 0;

        return view('tasks', compact('tasks', 'total', 'done', 'progress'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(['title' => 'required|string|max:120']);
        $request->user()->tasks()->create($data);

        return back();
    }

    public function toggle(Request $request, Task $task)
    {
        abort_unless($task->user_id === $request->user()->id, 403);
        $task->update(['done' => ! $task->done]);

        return back()->with('celebrate', $task->done);
    }

    public function destroy(Request $request, Task $task)
    {
        abort_unless($task->user_id === $request->user()->id, 403);
        $task->delete();

        return back();
    }
}