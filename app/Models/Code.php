<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Code extends Model
{
    use HasFactory;

    protected $fillable = [
        'batch_id',
        'code_hash',
        'claimed_by',
        'claimed_at',
    ];

    /**
     * The batch this code belongs to.
     */
    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }

    /**
     * The user who claimed this code (if any).
     */
    public function claimedBy()
    {
        return $this->belongsTo(User::class, 'claimed_by');
    }
}
