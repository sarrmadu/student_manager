@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Liste des Étudiants</h2>
    <a href="{{ route('etudiants.create') }}" class="btn btn-primary">Nouvel Étudiant</a>
</div>

<!-- Formulaire de recherche simple -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('etudiants.index') }}">
            <div class="row">
                <div class="col-md-8">
                    <input type="text" name="search" class="form-control" 
                           placeholder="Rechercher par nom ou email..." value="{{ request('search') }}">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary">Rechercher</button>
                    <a href="{{ route('etudiants.index') }}" class="btn btn-secondary">Reset</a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Date de naissance</th>
                    <th>Filière</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($etudiants as $etudiant)
                <tr>
                    <td>{{ $etudiant->id }}</td>
                    <td>{{ $etudiant->nom }}</td>
                    <td>{{ $etudiant->email }}</td>
                    <td>{{ $etudiant->date_naissance ? $etudiant->date_naissance->format('d/m/Y') : 'N/A' }}</td>
                    <td>{{ $etudiant->filiere->nom }}</td>
                    <td>
                        <form action="{{ route('etudiants.destroy', $etudiant) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" 
                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet étudiant ?')">
                                Supprimer
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="d-flex justify-content-center">
            {{ $etudiants->links() }}
        </div>
    </div>
</div>
@endsection