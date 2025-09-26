<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('supporter_phones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supporter_id')
                  ->constrained('supporters')
                  ->cascadeOnDelete();
            $table->string('phone_number');
            $table->boolean('is_primary')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supporter_phones');
    }
};
