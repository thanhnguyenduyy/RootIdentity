<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Create todos table
 * Stores security tasks linked to root identities
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('todos', function (Blueprint $table) {
            $table->id();
            // Foreign key to root_accounts
            $table->foreignId('root_id')->constrained('root_accounts')->onDelete('cascade');
            // Task title/description
            $table->string('title');
            // Target deadline
            $table->date('deadline')->nullable();
            // Status: pending, completed, overdue
            $table->enum('status', ['pending', 'completed', 'overdue'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('todos');
    }
};
