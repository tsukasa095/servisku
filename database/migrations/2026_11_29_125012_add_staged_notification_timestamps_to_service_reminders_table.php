
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('service_reminders', function (Blueprint $table) {
            $table->timestamp('date_notified_7_days_at')->nullable();
            $table->timestamp('date_notified_3_days_at')->nullable();
            $table->timestamp('date_notified_due_at')->nullable();

            $table->timestamp('odometer_notified_500_km_at')->nullable();
            $table->timestamp('odometer_notified_200_km_at')->nullable();
            $table->timestamp('odometer_notified_due_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('service_reminders', function (Blueprint $table) {
            $table->dropColumn([
                'date_notified_7_days_at',
                'date_notified_3_days_at',
                'date_notified_due_at',
                'odometer_notified_500_km_at',
                'odometer_notified_200_km_at',
                'odometer_notified_due_at',
            ]);
        });
    }
};
