<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil user yang sedang login beserta projeknya
        $user = Auth::user();
        $projects = $user->projects; 
        
        return view('home', compact('projects'));
    }
}