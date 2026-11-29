<?php

namespace App\Policies;

use App\Models\ServiceReminder;
use App\Models\User;

class ServiceReminderPolicy
{
    // Pengguna yang sudah login boleh melihat daftar pengingat.
    public function viewAny(User $user): bool
    {
        return true;
    }

    // Pengguna hanya boleh melihat pengingat kendaraan miliknya.
    public function view(User $user, ServiceReminder $serviceReminder): bool
    {
        return $user->id === $serviceReminder->vehicle->user_id;
    }

    // Pengguna yang sudah login boleh membuat pengingat.
    public function create(User $user): bool
    {
        return true;
    }

    // Pengguna hanya boleh mengubah pengingat kendaraan miliknya.
    public function update(User $user, ServiceReminder $serviceReminder): bool
    {
        return $user->id === $serviceReminder->vehicle->user_id;
    }

    // Pengguna hanya boleh menghapus pengingat kendaraan miliknya.
    public function delete(User $user, ServiceReminder $serviceReminder): bool
    {
        return $user->id === $serviceReminder->vehicle->user_id;
    }
}
