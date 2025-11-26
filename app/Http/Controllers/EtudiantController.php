<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use App\Models\Filiere;
use Illuminate\Http\Request;

class EtudiantController extends Controller
{
    public function index(Request $request)
        {
            $query = Etudiant::with('filiere');
            
            if ($request->has('search') && $request->search != '') {
                $query->where('nom', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%');
            }

            $etudiants = $query->paginate(10);
            return view('etudiants.index', compact('etudiants'));
        }

    public function create()
        {
            $filieres = Filiere::all();
            return view('etudiants.create', compact('filieres'));
        }

    public function store(Request $request)
        {
            $request->validate([
                'nom' => 'required|string|max:255',
                'email' => 'required|email|unique:etudiants',
                'date_naissance' => 'nullable|date',
                'filiere_id' => 'required|exists:filieres,id',
            ]);

            Etudiant::create($request->all());

            return redirect()->route('etudiants.index')
                ->with('success', 'Étudiant créé avec succès.');
        }
    public function destroy(Etudiant $etudiant)
        {
            $etudiant->delete();

            return redirect()->route('etudiants.index')
                ->with('success', 'Étudiant supprimé avec succès.');
        }
}