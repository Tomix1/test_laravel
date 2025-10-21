<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('service_variant_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->dateTime('time_from');
            $table->dateTime('time_to');
            $table->string('client_name');
            $table->string('client_phone');

            $table->index(['time_from', 'time_to']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
