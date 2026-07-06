<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task; // Tambahan wajib untuk nyimpen tasks
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;

class AiAssistantController extends Controller
{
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
        return 'gemini-1.5-flash';
    }

    // --- INI YANG KEMARIN HILANG: Method untuk nyimpen form Buat Projek ---
    public function create(Request $request)
    {
        // 1. Validasi input dari form
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'tasks' => 'required|array',
        ]);

        $user = Auth::user();

        // 2. Simpan Projek Baru
        $project = Project::create([
            'user_id' => $user->id,
            'title' => $request->title,
            'description' => $request->description,
            'progress' => 0, // Awal buat pasti 0%
        ]);

        // 3. Simpan Patokan Tugas (Tasks) yang di-looping
        if (!empty($request->tasks)) {
            foreach ($request->tasks as $taskTitle) {
                if (!empty($taskTitle)) {
                    Task::create([
                        'project_id' => $project->id,
                        'title' => $taskTitle,
                        'is_completed' => false,
                        'points' => 10, // Default poin
                    ]);
                }
            }
        }

        // 4. Balik ke halaman sebelumnya dengan sukses
        return redirect()->back()->with('success', 'Projek AI berhasil dibuat!');
    }

    // --- METHOD CHAT (TIDAK DIUBAH SAMA SEKALI, SUDAH AMAN) ---
    public function chat(Request $request)
    {
        $request->validate(['message' => 'required|string']);
        $user = Auth::user();
        $apiKey = trim($user->gemini_api_key);

        if (!$apiKey) return response()->json(['reply' => 'API Key belum diisi.']);

        // --- KONTEKS PROJEK ---
        $projects = Project::where('user_id', $user->id)->with('tasks')->get();
        $context = "Data Projek User:\n";
        foreach ($projects as $p) {
            $context .= "- Projek '{$p->title}' (Progres: {$p->progress}%)\n";
        }

        // --- SISTEM PROMPT (MENGUNCI KONTEKS) ---
        $systemInstructions = "Kamu adalah AI Asisten Projek. Jawab HANYA seputar manajemen projek. JIKA user bertanya di luar konteks (cuaca, politik, resep, dll), TOLAK dengan sopan dan arahkan kembali ke projek. Gunakan bahasa santai (lo/gue). Data projek user: {$context}";

        $model = $this->getSupportedModel($apiKey);
        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key=" . $apiKey;

        try {
            $response = Http::withoutVerifying()->post($url, [
                'contents' => [['parts' => [['text' => $systemInstructions . "\nUser: " . $request->message]]]]
            ]);

            if ($response->successful()) {
                $text = $response->json()['candidates'][0]['content']['parts'][0]['text'] ?? 'Respon kosong.';
                return response()->json(['reply' => $text]);
            }
            return response()->json(['reply' => 'API Error: ' . $response->status()]);
        } catch (\Exception $e) {
            return response()->json(['reply' => 'Error: ' . $e->getMessage()]);
        }
    }
}