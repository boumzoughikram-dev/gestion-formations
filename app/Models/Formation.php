<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Formation extends Model
{
    protected $fillable = [
        'nom',
        'description',
        'date_debut',
        'duree_heures',
        'prix',
        'statut'
    ];

    protected $casts = [
        'date_debut' => 'date:Y-m-d',
    ];
}
