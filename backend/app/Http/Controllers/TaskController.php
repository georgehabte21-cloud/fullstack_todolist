<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
  public function index()
{
    return Task::where('user_id', Auth::id())
        ->latest()
        ->get();
}
 public function store(Request $request)
{
    $task = Task::create([
    'title' => $request->title,
    'catagory' => $request->catagory,
    'priority' => $request->priority,
    'user_id' => Auth::id()
]);

    return response()->json([
        "task"=>$task,
        "message"=>'Task added successfully']);
}

    public function destroy(int $id)
{
    Task::where('id', $id)
        ->where('user_id', Auth::id())
        ->delete();

    return response()->json([
        'message' => 'Task Deleted Successfully'
    ]);
}

    public function toggle(int $id)
{
    $task = Task::where('id', $id)
        ->where('user_id', Auth::id())
        ->first();

    if (!$task) {
        return response()->json(['message' => 'Not found'], 404);
    }

    $task->completed = !$task->completed;
    $task->save();

    return response()->json($task);
}
    public function update(Request $request, int $id)
{
    Task::where('id', $id)
        ->where('user_id', Auth::id())
        ->update([
            'title' => $request->title,
            'priority' => $request->priority
        ]);

    return response()->json([
        "message" => "Task update successfully"
    ]);
}

}