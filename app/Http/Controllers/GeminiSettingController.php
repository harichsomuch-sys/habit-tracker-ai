<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class GeminiSettingController extends Controller
{
    // Logic untuk menyimpan/memperbarui API Key Gemini
    public function updateApiKey(Request $request)
    {
        $request->validate([
            'gemini_api_key' => ['required', 'string'],
        ]);

        /** @var User $user */
        $user = Auth::user();
        $user->gemini_api_key = $request->gemini_api_key;
        $user->save();

        return back()->with('success_gemini', 'API Key Gemini lo berhasil terhubung!');
    }
}