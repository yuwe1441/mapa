<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class ReportRecipient extends Model
{
    // only include columns that are guaranteed to exist in the table
    protected $fillable = ['email','name','role','active'];

    // safe default columns to select when callers don't specify columns
    protected static $safeSelect = ['id', 'name', 'email', 'role'];

    protected $casts = [
        'active' => 'boolean',
    ];

    /**
     * Scope a query to only active recipients.
     * If $columns provided, those are used; otherwise a safe default list is selected.
     */
    public function scopeActive($q, $columns = null)
    {
        $q = $q->where('active', true);
        // if caller already specified select() later, we won't override it; this applies only when no explicit columns requested
        if ($columns) {
            return $q->select($columns);
        }

        // defensive: if schema changed, compute available safe columns
        $available = [];
        foreach (self::$safeSelect as $col) {
            if (Schema::hasColumn($this->getTable(), $col)) {
                $available[] = $col;
            }
        }
        // fallback to id,name if somehow others missing
        if (empty($available)) {
            $available = ['id', 'name'];
        }
        return $q->select($available);
    }
}
