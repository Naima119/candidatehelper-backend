<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('supporters', function (Blueprint $table) {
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
            $table->string('email')->nullable();
            $table->text('address')->nullable();

            // Geolocation
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            // Verification & status
            $table->string('voter_id')->nullable();
            $table->string('photo_verification')->nullable();
            $table->string('fav_party')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');

            // Relations
            $table->foreignId('pollingstation_id')
                  ->nullable()
                  ->constrained('polling_stations')
                  ->cascadeOnDelete();

            $table->foreignId('district_id')
                  ->nullable()
                  ->constrained('districts')
                  ->cascadeOnDelete();

            $table->foreignId('region_id')
                  ->nullable()
                  ->constrained('regions')
                  ->cascadeOnDelete();

            // Users table relations – **hubi datatype BIGINT unsigned**
            $table->unsignedBigInteger('created_by')->nullable();
            $table->foreign('created_by')->references('id')->on('users')->cascadeOnDelete();

            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('updated_by')->references('id')->on('users')->cascadeOnDelete();

            // Soft deletes & timestamps
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supporters');
    }
};
