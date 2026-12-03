<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Skill;
use App\Models\Message;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        $profile = Profile::first();
        return view('index', compact('profile'));
    }

    public function about()
    {
        $profile = Profile::first();
        $skills = Skill::all();
        return view('about', compact('profile', 'skills'));
    }

    public function sendMessage(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'pesan' => 'required|string',
        ]);

        Message::create($validated);

        return redirect()->route('about')->with('success', 'Pesan berhasil dikirim dan disimpan ke database!');
    }
}
