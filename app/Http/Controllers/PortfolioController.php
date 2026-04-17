<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        $projects = \App\Models\Project::orderBy('year', 'desc')->get();
        
        // Group skills by category
        $skills = \App\Models\Skill::all()->groupBy('category');
        
        $settings = \App\Models\Setting::all()->pluck('value', 'key');
        
        return view('home', compact('projects', 'skills', 'settings'));
    }

    public function sendContact(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|max:100',
            'message' => 'required|string|max:2000',
        ]);

        // Logika pengiriman email bisa diletakkan di sini

        return redirect()->route('home')
            ->with('success', 'Terima kasih, Arthur telah menerima pesanmu.');
    }
}