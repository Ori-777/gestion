<?php

namespace App\Http\Controllers;

use App\Models\Collaborateur;

class EvaluationController extends Controller
{
    public function create($id)
    {
        $collaborateur = Collaborateur::with('user')
            ->findOrFail($id);

        return view(
            'examinateur.evaluations.create',
            compact('collaborateur')
        );
    }
}