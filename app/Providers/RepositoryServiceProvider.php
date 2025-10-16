<?php

namespace App\Providers;

use App\Repositories\Implementations\PermissionRepositoryImpl;
use App\Repositories\Implementations\RoleRepositoryImpl;
use App\Repositories\Implementations\UserModulRepositoryImpl;
use App\Repositories\PermissionRepository;
use App\Repositories\RoleRepository;
use Illuminate\Support\ServiceProvider;
use App\Repositories\UserRepository;
use App\Repositories\Implementations\UserRepositoryImpl;
use App\Repositories\UserModulRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(UserRepository::class, UserRepositoryImpl::class);
        $this->app->bind(RoleRepository::class, RoleRepositoryImpl::class);
        $this->app->bind(PermissionRepository::class, PermissionRepositoryImpl::class);
        $this->app->bind(\App\Repositories\SiswaRepository::class, \App\Repositories\Implementations\SiswaRepositoryImpl::class);
        $this->app->bind(\App\Repositories\KelasRepository::class, \App\Repositories\Implementations\KelasRepositoryImpl::class);
        $this->app->bind(\App\Repositories\AuthorizationRepository::class, \App\Repositories\Implementations\AuthorizationRepositoryImpl::class);
        $this->app->bind(UserModulRepository::class, UserModulRepositoryImpl::class);
    }
}
