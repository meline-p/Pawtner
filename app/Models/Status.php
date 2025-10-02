<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    protected $table = 'status';

    protected $fillable = [
        'id',
        'name',
        'slug',
        'category_id'
    ];

    /**
     * Relation avec les catégories (clé étrangère category_id)
     * Un statut appartient à une catégorie
     */
    public function category()
    {
        return $this->belongsTo(StatusCategory::class);
    }
}
