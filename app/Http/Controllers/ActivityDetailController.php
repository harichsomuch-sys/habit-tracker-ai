<?php

namespace App\Http\Controllers;

use App\Models\Project;

class ActivityDetailController extends Controller
{
    public function show($id)
    {
        $project = Project::with('tasks')->findOrFail($id);
        return view('activity-detail', compact('project'));
    }

    // TAMBAHIN METHOD INI BRO
    public function destroy($id)
    {
        $project = Project::findOrFail($id);
        $project->tasks()->delete(); // Hapus task-nya dulu biar gak nyangkut
        $project->delete(); // Baru hapus projeknya
        
        return redirect('/home')->with('success', 'Projek berhasil dihapus!');
    }
}