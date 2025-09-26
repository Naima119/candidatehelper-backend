<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bus_routes', function (Blueprint $table) {
            $table->id();
            $table->decimal('origin_lat',10,7);
            $table->decimal('origin_lng',10,7);
            $table->decimal('destination_lat',10,7);
            $table->decimal('destination_lng',10,7);
            $table->json('route_path')->nullable();
            $table->decimal('distance_km',8,2)->nullable();
            $table->integer('duration_min')->nullable();
            $table->decimal('estimated_cost',10,2)->nullable();
            $table->foreignId('event_id')->nullable()->constrained('events')->cascadeOnDelete();
            $table->enum('status',['active','inactive'])->default('active');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bus_routes');
    }
};
