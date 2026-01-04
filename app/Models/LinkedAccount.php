<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model: LinkedAccount
 * Represents a platform account linked to a root identity
 */
class LinkedAccount extends Model
{
    protected $table = 'linked_accounts';

    protected $fillable = [
        'root_id',
        'platform',
        'username',
        'status',
        'notes',
    ];

    /**
     * Get the root account this linked account belongs to
     */
    public function rootAccount(): BelongsTo
    {
        return $this->belongsTo(RootAccount::class, 'root_id');
    }
}
