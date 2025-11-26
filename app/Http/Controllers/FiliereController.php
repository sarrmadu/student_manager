<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use Illuminate\Http\Request;

class FiliereController extends Controller
{
    public function index()
        {
            $filieres = Filiere::withCount('etudiants')->get();
            return view('filieres.index', compact('filieres'));
        }

    public function create()
        {
            return view('filieres.create');
        }

    public function store(Request $request)
        {
            $request->validate([
                'nom' => 'required|string|max:255|unique:filieres',
            ]);

            Filiere::create($request->all());

            return redirect()->route('filieres.index')
                ->with('success', 'Filière créée avec succès.');
        }

    public function destroy(Filiere $filiere)
        {
            if ($filiere->etudiants()->count() > 0) {
                return redirect()->route('filieres.index')
                    ->with('error', 'Impossible de supprimer la filière .');
            }

            $filiere->delete();

            return redirect()->route('filieres.index')
                ->with('success', 'Filière supprimée avec succès.');
        }
}