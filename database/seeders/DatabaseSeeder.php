<?php

namespace Database\Seeders;

use App\Models\ServiceRecord;
use App\Models\ServiceReminder;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Menjalankan seeder aplikasi.
     */
    public function run(): void
    {
        // Seeder data demo hanya boleh dijalankan di local atau testing.
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        // Password akun demo harus dikonfigurasi melalui environment.
        $password = config('app.demo_user_password');

        if (! is_string($password) || strlen($password) < 12) {
            return;
        }

        // Membuat akun demo jika belum tersedia.
        $user = User::firstOrCreate(
            ['email' => 'demo@servisku.test'],
            [
                'name' => 'Pengguna Demo',
                'password' => Hash::make($password),
                'email_verified_at' => now(),
            ]
        );

        // Hindari membuat data kendaraan berulang.
        if ($user->vehicles()->exists()) {
            return;
        }

        // Membuat tiga kendaraan contoh.
        $vehicles = Vehicle::factory()
            ->count(3)
            ->for($user)
            ->create();

        // Membuat riwayat servis dan pengingat untuk setiap kendaraan.
        foreach ($vehicles as $vehicle) {
            ServiceRecord::factory()
                ->count(2)
                ->for($vehicle)
                ->create();

            ServiceReminder::factory()
                ->count(2)
                ->for($vehicle)
                ->create();
        }
    }
}
