<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factory untuk menghasilkan data kendaraan demo.
 *
 * @extends Factory<\App\Models\Vehicle>
 */
class VehicleFactory extends Factory
{
    public function definition(): array
    {
        $vehicles = [
            [
                'brand' => 'Honda',
                'model' => 'Vario 160',
                'vehicle_type' => 'motor',
            ],
            [
                'brand' => 'Yamaha',
                'model' => 'NMAX',
                'vehicle_type' => 'motor',
            ],
            [
                'brand' => 'Toyota',
                'model' => 'Avanza',
                'vehicle_type' => 'car',
            ],
            [
                'brand' => 'Honda',
                'model' => 'Brio',
                'vehicle_type' => 'car',
            ],
        ];

        $vehicle = fake()->randomElement($vehicles);

        return [
            'user_id' => User::factory(),
            'name' => $vehicle['brand'] . ' ' . $vehicle['model'],
            'brand' => $vehicle['brand'],
            'model' => $vehicle['model'],
            'vehicle_type' => $vehicle['vehicle_type'],
            'plate_number' => fake()->bothify('B-####-???'),
            'year' => fake()->numberBetween(2018, 2026),
            'current_odometer' => fake()->numberBetween(1000, 80000),
            'purchase_date' => fake()->dateTimeBetween('-5 years', 'now'),
        ];
    }
}
