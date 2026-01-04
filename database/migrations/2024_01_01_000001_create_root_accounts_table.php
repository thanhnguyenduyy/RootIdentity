<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Create root_accounts table
 * Stores main identity accounts (Gmail, Phone, Apple, Other)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('root_accounts', function (Blueprint $table) {
            $table->id();
            // Type: gmail, phone, apple, other
            $table->enum('type', ['gmail', 'phone', 'apple', 'other'])->default('gmail');
            // Email or phone number
            $table->string('identifier');
            // Purposes stored as JSON array: ['Work', 'Personal', 'Gaming', etc.]
            $table->json('purposes')->nullable();
            // Status: active, restricted, banned, inactive
            $table->enum('status', ['active', 'restricted', 'banned', 'inactive'])->default('active');
            // Short description/bio
            $table->text('notes')->nullable();
            // Long-form security intelligence
            $table->text('intelligence')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('root_accounts');
    }
};
