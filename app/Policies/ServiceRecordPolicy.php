<?php

namespace App\Policies;

use App\Models\ServiceRecord;
use App\Models\User;

class ServiceRecordPolicy
{
    // Pengguna yang sudah login boleh melihat daftar riwayat servis miliknya.
    public function viewAny(User $user): bool
    {
        return true;
    }

    // Pengguna hanya boleh melihat riwayat servis kendaraan miliknya.
    public function view(User $user, ServiceRecord $serviceRecord): bool
    {
        return $user->id === $serviceRecord->vehicle->user_id;
    }

    // Pengguna yang sudah login boleh menambahkan riwayat servis.
    public function create(User $user): bool
    {
        return true;
    }

    // Pengguna hanya boleh mengubah riwayat servis kendaraannya sendiri.
    public function update(User $user, ServiceRecord $serviceRecord): bool
    {
        return $user->id === $serviceRecord->vehicle->user_id;
    }

    // Pengguna hanya boleh menghapus riwayat servis kendaraannya sendiri.
    public function delete(User $user, ServiceRecord $serviceRecord): bool
    {
        return $user->id === $serviceRecord->vehicle->user_id;
    }
}
