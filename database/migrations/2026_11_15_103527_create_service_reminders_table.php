
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_reminders', function (Blueprint $table) {
            $table->id();

            $table->foreignId('vehicle_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('title');

            $table->enum('reminder_type', [
                'date',
                'odometer',
                'both'
            ]);

            $table->date('target_date')->nullable();
            $table->unsignedInteger('target_odometer')->nullable();

            $table->unsignedInteger('threshold_days')->default(7);
            $table->unsignedInteger('threshold_km')->default(500);

            $table->boolean('is_active')->default(true);

            $table->timestamp('completed_at')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index([
                'vehicle_id',
                'is_active',
                'target_date',
                'target_odometer'
            ], 'service_reminders_lookup_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_reminders');
    }
};
