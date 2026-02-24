<?php

namespace App\Providers;

use App\Models\Tasks;
use App\Policies\TaskPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Политики приложения
     */
    protected $policies = [
        Tasks::class => TaskPolicy::class, 
    ];

    /**
     * Регистрируем все политики 
     */
    public function boot(): void
    {
        $this->registerPolicies();  
    }
}
