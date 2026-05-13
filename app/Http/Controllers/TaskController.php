<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Task::latest();

        match ($request->filter) {
            'pending'   => $query->where('is_completed', false),
            'completed' => $query->where('is_completed', true),
            'high'      => $query->where('priority', 'high'),
            default     => null,
        };

        $tasks = $query->get();

        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'priority'    => 'required|in:low,medium,high',
        ]);

        Task::create([
            'title'        => $request->title,
            'description'  => $request->description,
            'priority'     => $request->priority,
            'is_completed' => false,
            'user_id'      => Auth::id(),
        ]);

        return redirect()->route('tasks.index')
            ->with('success', 'Tugas berhasil ditambahkan!');
    }

    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string|max:1000',
            'priority'     => 'required|in:low,medium,high',
            'is_completed' => 'required|in:0,1',
        ]);

        $task->update([
            'title'        => $request->title,
            'description'  => $request->description,
            'priority'     => $request->priority,
            'is_completed' => (bool) $request->is_completed,
        ]);

        return redirect()->route('tasks.index')
            ->with('success', 'Tugas berhasil diperbarui!');
    }

    public function toggle(Task $task)
    {
        $task->update(['is_completed' => !$task->is_completed]);

        return back()->with('success',
            $task->is_completed ? 'Tugas ditandai selesai!' : 'Tugas dikembalikan ke belum selesai.');
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'Tugas berhasil dihapus!');
    }
}