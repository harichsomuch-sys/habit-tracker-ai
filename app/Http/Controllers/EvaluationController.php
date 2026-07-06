<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class EvaluationController extends Controller
{
    // Fungsi ini mencegah error 404 dengan mengecek model yang tersedia di API Key Anda
    private function getSupportedModel($apiKey)
    {
        $response = Http::withoutVerifying()->get("https://generativelanguage.googleapis.com/v1beta/models?key=" . $apiKey);
        if ($response->successful()) {
            foreach ($response->json()['models'] ?? [] as $model) {
                if (in_array('generateContent', $model['supportedGenerationMethods'] ?? [])) {
                    return str_replace('models/', '', $model['name']);
                }
            }
        }
        return 'gemini-1.5-flash'; // Fallback
    }

    public function index()
    {
        $user = Auth::user();
        $projects = Project::where('user_id', $user->id)->with('tasks')->get();
        
        $totalProjects = $projects->count();
        $avgProgress = $totalProjects > 0 ? $projects->avg('progress') : 0;
        
        $totalPoin = Task::where('is_completed', true)
            ->whereHas('project', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })->sum('points');

        $labels = $projects->pluck('title');
        $data = $projects->map(function($project) {
            return $project->tasks->where('is_completed', true)->sum('points');
        });

        return view('evaluation', compact('projects', 'totalProjects', 'totalPoin', 'labels', 'data', 'avgProgress'));
    }

    public function generateAi(Request $request)
    {
        $request->validate(['project_id' => 'required|exists:projects,id']);
        $user = Auth::user();
        $apiKey = trim($user->gemini_api_key);
        $project = Project::with('tasks')->where('id', $request->project_id)->where('user_id', $user->id)->firstOrFail();

        if (empty($apiKey)) return response()->json(['reply' => 'API Key belum diisi.']);

        $model = $this->getSupportedModel($apiKey);
        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key=" . $apiKey;

        try {
            $response = Http::withoutVerifying()->post($url, [
                'contents' => [['parts' => [['text' => "Evaluasi progres projek '{$project->title}' sebesar {$project->progress}%. Berikan saran singkat."]]]]
            ]);

            if ($response->successful()) {
                $reply = $response->json()['candidates'][0]['content']['parts'][0]['text'] ?? 'Respon kosong.';
                return response()->json(['reply' => $reply]);
            }
            return response()->json(['reply' => 'Google Error: ' . $response->body()]);
        } catch (\Exception $e) {
            return response()->json(['reply' => 'Gagal konek: ' . $e->getMessage()]);
        }
    }
}