<?php

namespace Database\Factories;

use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factory untuk menghasilkan data riwayat servis demo.
 *
 * @extends Factory<\App\Models\ServiceRecord>
 */
class ServiceRecordFactory extends Factory
{
    public function definition(): array
    {
        $serviceTypes = [
            'oil_change',
            'tune_up',
            'routine',
            'tires',
            'brakes',
            'other',
        ];

        return [
            'vehicle_id' => Vehicle::factory(),
            'service_date' => fake()->dateTimeBetween('-2 years', 'now'),
            'odometer' => fake()->numberBetween(1000, 80000),
            'service_type' => fake()->randomElement($serviceTypes),
            'description' => fake()->sentence(),
            'workshop_name' => fake()->randomElement([
                'Bengkel Resmi',
                'Bengkel Motor Jaya',
                'Auto Service Center',
                'Bengkel Mandiri',
            ]),
            'cost' => fake()->randomFloat(2, 50000, 1500000),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
