<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('polling_stations', function (Blueprint $table) {
            $table->id(); // PK auto-increment
            $table->foreignId('district_id')
                  ->constrained('districts')
                  ->cascadeOnDelete();
            $table->string('name');
            $table->decimal('latitude', 10, 7); // Required
            $table->decimal('longitude', 10, 7); // Required
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('polling_stations');
    }
};
