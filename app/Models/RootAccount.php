<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model: RootAccount
 * Represents a root identity (Gmail, Phone, Apple, Other)
 */
class RootAccount extends Model
{
    protected $table = 'root_accounts';

    protected $fillable = [
        'type',
        'identifier',
        'purposes',
        'status',
        'notes',
        'intelligence',
    ];

    // Cast purposes JSON to array
    protected $casts = [
        'purposes' => 'array',
    ];

    /**
     * Get all linked platform accounts for this root
     */
    public function linkedAccounts(): HasMany
    {
        return $this->hasMany(LinkedAccount::class, 'root_id');
    }

    /**
     * Get all todos for this root
     */
    public function todos(): HasMany
    {
        return $this->hasMany(Todo::class, 'root_id');
    }
}
