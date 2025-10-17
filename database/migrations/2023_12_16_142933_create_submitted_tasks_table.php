<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('submitted_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assignment_id')->references('assignment_id')->on('assignments')->onDelete('cascade');
            $table->foreignId('trainee_id')->references('id')->on('users')->constrained('users');
            $table->string('file_path');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submitted_tasks');
    }
};
