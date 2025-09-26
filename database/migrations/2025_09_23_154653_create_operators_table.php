<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('operators', function (Blueprint $table) {
            $table->id(); // PK auto-increment

            // Personal info
            $table->string('firstname');
            $table->string('middlename')->nullable();
            $table->string('lastname');
            $table->string('fourthname')->nullable();
            $table->date('birthdate')->nullable();
            $table->enum('gender', ['m', 'f', 'other']);
            $table->string('language')->nullable();
            $table->text('special_needs')->nullable();
            $table->string('email')->unique()->nullable();
            $table->text('address')->nullable();

            // Geolocation
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            // Role & status
            $table->enum('role', ['operator', 'supervisor', 'admin'])->default('operator');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');

            // Audit fields
            $table->foreignId('created_by')->nullable()->constrained('users')->cascadeOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->cascadeOnDelete();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('operators');
    }
};
