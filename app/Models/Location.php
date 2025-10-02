<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $table = 'locations';

    protected $fillable = [
        'id',
        'name',
        'address',
        'city_id'
    ];

    /**
     * Relation avec les villes (clé étrangère city_id)
     * Une race appartient à une espèce
     */
    public function city()
    {
        return $this->belongsTo(City::class);
    }
}
