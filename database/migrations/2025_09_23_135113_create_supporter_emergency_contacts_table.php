<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('supporter_emergency_contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supporter_id')
                  ->constrained('supporters')
                  ->cascadeOnDelete();
            $table->string('name');
            $table->string('relation')->nullable();
            $table->string('phone_number');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supporter_emergency_contacts');
    }
};
