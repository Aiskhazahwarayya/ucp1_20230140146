<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void 
    {
        // Gate Khusus untuk Produk & Kategori (Hanya role 'admin')
        Gate::define('manage-category', function (User $user) {
            return $user->role === 'admin';
        });
    }
}