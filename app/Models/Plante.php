<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plante extends Model
{
protected $fillable = [
    'nom_commun', 
    'nom_scientifique', 
    'description_medicale', 
    'maladies_liees', 
    'image_url',
    'latitude',  
    'longitude',  
    'district'   
];
}
