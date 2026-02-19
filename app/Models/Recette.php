<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recette extends Model
{
use HasFactory;

    // Champs qu'on peut remplir massivement
    protected $fillable = [
        'titre', 
        'description', 
        'temps_preparation', 
        'difficulte', 
        'regime_alimentaire'
    ];

    // Relation avec les ingrédients
    public function ingredients()
    {
        return $this->belongsToMany(Ingredient::class)
                    ->withPivot('quantite', 'unite');
    }

    // Relation avec les catégories
    public function categories()
    {
        return $this->belongsToMany(Categorie::class);
    }

    /* Relation avec le planning
    public function plannings()
    {
        return $this->belongsToMany(Planning::class)
                    ->withPivot('jour', 'moment'); // lundi, mardi... / midi, soir
    }*/
}
