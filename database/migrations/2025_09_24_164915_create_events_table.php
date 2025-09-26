<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255);
            $table->enum('type',['rally','fundraiser','training','meeting','other']);
            $table->string('category', 100);
            $table->string('timezone', 100);
            $table->text('description');
            $table->text('objective')->nullable();
            $table->json('tags')->nullable();
            $table->enum('priority',['low','medium','high'])->default('low');
            $table->dateTime('start_time');
            $table->dateTime('end_time');
            $table->enum('recurrence',['none','daily','weekly','custom'])->default('none');
            $table->json('recurrence_rule')->nullable();
            $table->dateTime('setup_time')->nullable();
            $table->dateTime('teardown_time')->nullable();
            $table->string('venue',255);
            $table->string('city',100);
            $table->foreignId('district_id')->constrained('districts')->cascadeOnDelete();
            $table->foreignId('region_id')->constrained('regions')->cascadeOnDelete();
            $table->string('address',255);
            $table->decimal('lat',10,7)->nullable();
            $table->decimal('lng',10,7)->nullable();
            $table->integer('max_capacity');
            $table->integer('expected_attendance')->nullable();
            $table->integer('actual_attendance')->nullable();
            $table->decimal('budget_amount',12,2);
            $table->decimal('estimated_cost',12,2)->nullable();
            $table->foreignId('funding_source_id')->nullable()->constrained('funds')->cascadeOnDelete();
            $table->enum('status',['planned','scheduled','in_progress','completed','cancelled'])->default('planned');
            $table->json('media_links')->nullable();
            $table->string('organizer_name',150);
            $table->string('organizer_contact',50);
            $table->string('backup_contact',50)->nullable();
            $table->foreignId('assigned_operator_id')->nullable()->constrained('operators')->cascadeOnDelete();
            $table->text('risk_assessment')->nullable();
            $table->text('contingency_plan')->nullable();
            $table->string('feedback_link',255)->nullable();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->foreignId('updated_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
