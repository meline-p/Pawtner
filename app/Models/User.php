<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $table = 'users';

    const ROLE_USER = 'ROLE_USER';
    const ROLE_ADMIN = 'ROLE_ADMIN';
    const ROLE_REFUGE = 'ROLE_REFUGE';
    const ROLE_PARTICULIER = 'ROLE_PARTICULIER';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'id',
        'first_name',
        'last_name',
        'shelter_name',
        'civility',
        'description',
        'type_id',
        'location_id',
        'infos',
        'email',
        'password',
        'roles'
    ];

    protected $casts = [
        'infos' => 'array',
        'roles' => 'array'
    ];

    protected $attributes = [
        'roles' => '["ROLE_USER"]',
    ];


    const MALE = "Mr";
    const FEMALE = "Mme";
    const SHELTER = "Refuge";

    const CIVILITIES = [
        1 => self::MALE,
        2 => self::FEMALE,
        3 => self::SHELTER,
    ];

    /**
     * Relation avec les animaux
     * Un utilisateur peut avoir plusieurs animaux
     */
    public function animals()
    {
        return $this->hasMany(Animal::class);
    }

    /**
     * Relation avec les types d'utilisateurs (clé étrangère type_id)
     * Un utilisateur appartient à un type d'utilisateur
     */
    public function type()
    {
        return $this->belongsTo(UserType::class);
    }

    /**
     * Relation avec les adresses (clé étrangère location_id)
     * Un utilisateur a une adresse
     */
    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
