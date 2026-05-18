<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{ // <--- 這是類別的開始 (1)

    public function index()
    {
        $tasks = Task::all();
        return view('tasks', compact('tasks'));
    } // <--- 這是 index 的結束

    public function store(Request $request)
{
    $task = \App\Models\Task::create([
        'title' => $request->title,
        'is_completed' => false
    ]);

    // 回傳 JSON，讓前端 JavaScript 接收
    return response()->json($task);
}

public function destroy($id)
{
    $task = \App\Models\Task::findOrFail($id);
    $task->delete();

    // 回傳成功訊號
    return response()->json(['success' => true]);
}
public function update(Request $request, $id)
{
    $task = \App\Models\Task::findOrFail($id);
    $task->update([
        'title' => $request->title
    ]);

    return response()->json($task);
}
} 