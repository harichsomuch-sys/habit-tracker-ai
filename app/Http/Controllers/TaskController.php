<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function update(Request $request)
    {
        $task = Task::findOrFail($request->id);
        
        // Toggle status
        $task->is_completed = !$task->is_completed;
        $task->save();

        // Hitung Progres
        $project = $task->project;
        if ($project) {
            $totalPoints = $project->tasks->sum('points');
            $completedPoints = $project->tasks->where('is_completed', true)->sum('points');
            
            // Rumus progress (0-100)
            $newProgress = ($totalPoints > 0) ? ($completedPoints / $totalPoints) * 100 : 0;
            
            $project->update(['progress' => (int)$newProgress]);
        }

        return back()->with('success', 'Progress diperbarui!');
    }
}