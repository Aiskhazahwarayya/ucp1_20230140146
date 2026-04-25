<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    /**
     * Izinkan semua user (Admin & User biasa) untuk melihat daftar produk.
     */
    public function viewAny(User $user): bool
    {
        return true; 
    }

    /**
     * Izinkan semua user untuk melihat detail produk.
     */
    public function view(User $user, Product $product): bool
    {
        return true;
    }

    /**
     * Hanya Admin yang boleh menambah produk.
     */
    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Hanya Admin yang boleh mengedit produk.
     */
    public function update(User $user, Product $product): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Hanya Admin yang boleh menghapus produk.
     */
    public function delete(User $user, Product $product): bool
    {
        return $user->role === 'admin';
    }
}