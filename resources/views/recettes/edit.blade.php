@extends('recettes.layout')

@section('title', 'Modifier ' . $recette->titre)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Modifier "{{ $recette->titre }}"</h1>
    <a href="{{ route('recettes.recette', $recette) }}" class="btn btn-secondary">Retour</a>
</div>

<form action="{{ route('recettes.update', $recette) }}" method="POST">
    @csrf
    @method('PUT')
    
    <div class="mb-3">
        <label for="titre" class="form-label">Titre de la recette *</label>
        <input type="text" class="form-control" id="titre" name="titre" 
               value="{{ old('titre', $recette->titre) }}" required>
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $recette->description) }}</textarea>
    </div>

    <div class="row">
        <div class="col-md-4">
            <label for="temps_preparation" class="form-label">Temps de préparation (min) *</label>
            <input type="number" class="form-control" id="temps_preparation" name="temps_preparation" 
                   value="{{ old('temps_preparation', $recette->temps_preparation) }}" required>
        </div>
        
        <div class="col-md-4">
            <label for="difficulte" class="form-label">Difficulté *</label>
            <select class="form-select" id="difficulte" name="difficulte" required>
                <option value="facile" {{ $recette->difficulte == 'facile' ? 'selected' : '' }}>Facile</option>
                <option value="moyen" {{ $recette->difficulte == 'moyen' ? 'selected' : '' }}>Moyen</option>
                <option value="difficile" {{ $recette->difficulte == 'difficile' ? 'selected' : '' }}>Difficile</option>
            </select>
        </div>

        <div class="col-md-4">
            <label for="regime_alimentaire" class="form-label">Régime alimentaire *</label>
            <select class="form-select" id="regime_alimentaire" name="regime_alimentaire" required>
                <option value="normal" {{ $recette->regime_alimentaire == 'normal' ? 'selected' : '' }}>Normal</option>
                <option value="vegetarien" {{ $recette->regime_alimentaire == 'vegetarien' ? 'selected' : '' }}>Végétarien</option>
                <option value="vegan" {{ $recette->regime_alimentaire == 'vegan' ? 'selected' : '' }}>Vegan</option>
                <option value="sans_gluten" {{ $recette->regime_alimentaire == 'sans_gluten' ? 'selected' : '' }}>Sans gluten</option>
            </select>
        </div>
    </div>

    <button type="submit" class="btn btn-warning mt-4">Modifier la recette</button>
</form>
@endsection