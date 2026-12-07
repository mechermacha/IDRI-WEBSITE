<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('department_id')->constrained()->restrictOnDelete();
            $table->string('title_en');
            $table->string('title_sw')->nullable();
            $table->text('description_en');
            $table->text('description_sw')->nullable();
            $table->string('location')->nullable();
            // planned, ongoing, on_hold, completed, closed
            $table->string('status', 16)->default('planned')->index();
            $table->boolean('is_published')->default(false)->index();
            $table->date('started_on')->nullable();
            $table->date('completed_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
