<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use App\Models\Animal;
use App\Policies\AnimalPolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Les policies de l'application.
     */
    protected $policies = [
        Animal::class => AnimalPolicy::class,
    ];

    /**
     * Enregistrer les Gates de l'application.
     */
    public function boot()
    {
        $this->registerPolicies();
    }
}
