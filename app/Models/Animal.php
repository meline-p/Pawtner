<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Animal extends Model
{
    use HasFactory;

    protected $table = 'animals';

    protected $fillable = [
        'id',
        'name',
        'birthday',
        'sex',
        'species_id',
        'size',
        'infos',
        'status_id',
        'owner_id',
        'description'
    ];

    protected $casts = [
        'infos' => 'array',
    ];

    /**
     * Relation avec l'utilisateur (clé étrangère user_id)
     * Un animal appartient à un propriétaire
     */
    public function owner()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation avec les espèces (clé étrangère species_id)
     * Un animal appartient à une espèce
     */
    public function species()
    {
        return $this->belongsTo(Species::class);
    }

    /**
     * Relation avec les status (clé étrangère status_id)
     * Un animal a un statut
     */
    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    /**
     * Relation many-to-many avec Breed
     * Un animal peut avoir plusieurs race (croisé)
     * Une race peut concerner plusieurs animaux
     */
    public function breeds()
    {
        return $this->belongsToMany(Breed::class, 'animal_breeds', 'animal_id', 'breed_id');
    }
}
