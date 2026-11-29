<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Vehicle;

class VehiclePolicy
{
    // Pengguna yang sudah login boleh melihat daftar kendaraannya.
    public function viewAny(User $user): bool
    {
        return true;
    }

    // Pengguna hanya boleh melihat kendaraan miliknya.
    public function view(User $user, Vehicle $vehicle): bool
    {
        return $user->id === $vehicle->user_id;
    }

    // Pengguna yang sudah login boleh menambahkan kendaraan.
    public function create(User $user): bool
    {
        return true;
    }

    // Pengguna hanya boleh mengubah kendaraan miliknya.
    public function update(User $user, Vehicle $vehicle): bool
    {
        return $user->id === $vehicle->user_id;
    }

    // Pengguna hanya boleh menghapus kendaraan miliknya.
    public function delete(User $user, Vehicle $vehicle): bool
    {
        return $user->id === $vehicle->user_id;
    }
}
