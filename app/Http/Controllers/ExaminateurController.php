<?php

namespace App\Http\Controllers;

use App\Models\Collaborateur;

class ExaminateurController extends Controller
{
    public function index()
    {
        $collaborateurs = Collaborateur::with('user')->get();

        return view('examinateur.dashboard', compact('collaborateurs'));
    }
}
