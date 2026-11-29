<?php

namespace Database\Factories;

use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factory untuk menghasilkan data pengingat servis demo.
 *
 * @extends Factory<\App\Models\ServiceReminder>
 */
class ServiceReminderFactory extends Factory
{
    public function definition(): array
    {
        $reminderTypes = [
            'date',
            'odometer',
            'both',
        ];

        $type = fake()->randomElement($reminderTypes);

        return [
            'vehicle_id' => Vehicle::factory(),
            'title' => fake()->randomElement([
                'Penggantian Oli',
                'Servis Rutin',
                'Pemeriksaan Rem',
                'Pengecekan Ban',
                'Pemeriksaan Mesin',
            ]),
            'reminder_type' => $type,
            'target_date' => in_array($type, ['date', 'both'])
                ? fake()->dateTimeBetween('now', '+6 months')
                : null,
            'target_odometer' => in_array($type, ['odometer', 'both'])
                ? fake()->numberBetween(10000, 100000)
                : null,
            'threshold_days' => 7,
            'threshold_km' => 500,
            'is_active' => true,
            'completed_at' => null,
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
