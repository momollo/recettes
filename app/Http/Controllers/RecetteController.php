<?php

namespace App\Http\Controllers;

use App\Models\Recette;
use Illuminate\Http\Request;

class RecetteController extends Controller
{
    /**
     * Afficher la liste des recettes
     */
    public function index()
    {
        $recettes = Recette::all();
        return view('recettes.index', compact('recettes'));
    }

    /**
     * Afficher le formulaire de création
     */
    public function create()
    {
        return view('recettes.create');
    }

    /**
     * Enregistrer une nouvelle recette
     */
    public function store(Request $request)
    {
        // Validation des données
        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'temps_preparation' => 'required|integer|min:1',
            'difficulte' => 'required|in:facile,moyen,difficile',
            'regime_alimentaire' => 'required|in:normal,vegetarien,vegan,sans_gluten',
        ]);

        // Création de la recette
        Recette::create($request->all());

        return redirect()->route('recettes.index')
                         ->with('success', 'Recette créée avec succès !');
    }

    /**
     * Afficher une recette spécifique
     */
    public function show(Recette $recette)
    {
        return view('recettes.recette', compact('recette'));
    }

    /**
     * Afficher le formulaire d'édition
     */
    public function edit(Recette $recette)
    {
        return view('recettes.edit', compact('recette'));
    }

    /**
     * Mettre à jour une recette
     */
    public function update(Request $request, Recette $recette)
    {
        // Validation des données
        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'temps_preparation' => 'required|integer|min:1',
            'difficulte' => 'required|in:facile,moyen,difficile',
            'regime_alimentaire' => 'required|in:normal,vegetarien,vegan,sans_gluten',
        ]);

        // Mise à jour de la recette
        $recette->update($request->all());

        return redirect()->route('recettes.recette', $recette)
                         ->with('success', 'Recette modifiée avec succès !');
    }

    /**
     * Supprimer une recette
     */
    public function destroy(Recette $recette)
    {
        $recette->delete();

        return redirect()->route('recettes.index')
                         ->with('success', 'Recette supprimée avec succès !');
    }
}
