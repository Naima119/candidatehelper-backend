<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('operator_funds', function (Blueprint $table) {
    $table->id();
    $table->foreignId('operator_id')->constrained('operators')->cascadeOnDelete();
    $table->decimal('amount', 12, 2);
    $table->string('category')->nullable();
    $table->string('source')->nullable();
    $table->text('description')->nullable();
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('operator_funds');
    }
};
