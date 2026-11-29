<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('name');
            $table->string('brand');
            $table->string('model');
            $table->string('vehicle_type');

            $table->string('plate_number')->nullable();
            $table->unsignedSmallInteger('year')->nullable();

            $table->unsignedInteger('current_odometer')->default(0);
            $table->date('purchase_date')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
