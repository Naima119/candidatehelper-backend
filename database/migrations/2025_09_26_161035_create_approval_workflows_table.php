<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('approval_workflows', function (Blueprint $table) {
            $table->id();
            $table->string('entity_type'); // e.g., expense, fund
            $table->unsignedBigInteger('entity_id'); // record id
            $table->foreignId('approver_id')->constrained('users')->cascadeOnDelete();
            $table->enum('status',['pending','approved','rejected'])->default('pending');
            $table->text('comments')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('approval_workflows');
    }
};
