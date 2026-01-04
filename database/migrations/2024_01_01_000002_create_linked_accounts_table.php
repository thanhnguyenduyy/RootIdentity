<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Create linked_accounts table
 * Stores platform accounts linked to root identities
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('linked_accounts', function (Blueprint $table) {
            $table->id();
            // Foreign key to root_accounts
            $table->foreignId('root_id')->constrained('root_accounts')->onDelete('cascade');
            // Platform name: Facebook, TikTok, Instagram, etc.
            $table->string('platform');
            // Username/handle on the platform
            $table->string('username');
            // Status: active, restricted, banned, inactive
            $table->enum('status', ['active', 'restricted', 'banned', 'inactive'])->default('active');
            // Additional notes
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('linked_accounts');
    }
};
