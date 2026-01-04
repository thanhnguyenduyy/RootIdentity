<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model: Todo
 * Represents a security task linked to a root identity
 */
class Todo extends Model
{
    protected $table = 'todos';

    protected $fillable = [
        'root_id',
        'title',
        'deadline',
        'status',
    ];

    // Cast deadline to date
    protected $casts = [
        'deadline' => 'date',
    ];

    /**
     * Get the root account this todo belongs to
     */
    public function rootAccount(): BelongsTo
    {
        return $this->belongsTo(RootAccount::class, 'root_id');
    }

    /**
     * Check if the todo is overdue (preserves original logic)
     */
    public function isOverdue(): bool
    {
        if ($this->status === 'completed' || !$this->deadline) {
            return false;
        }
        return $this->deadline->lt(today());
    }
}
