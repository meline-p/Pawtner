<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Breed extends Model
{
    protected $table = 'animals';

    protected $fillable = [
        'id',
        'name',
        'species_id',
        'slug'
    ];

    /**
     * Relation avec les espèces (clé étrangère species_id)
     * Une race appartient à une espèce
     */
    public function species()
    {
        return $this->belongsTo(Species::class);
    }

    /**
     * Relation many-to-many avec Animal
     * Un animal peut avoir plusieurs race (croisé)
     * Une race peut concerner plusieurs animaux
     */
    public function animals()
    {
        return $this->belongsToMany(Animal::class, 'animal_breeds', 'breed_id', 'animal_id');
    }
}
