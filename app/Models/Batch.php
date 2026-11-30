<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Batch extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'points_per_code',
        'voided',
    ];

    /**
     * Codes that belong to this batch.
     */
    public function codes()
    {
        return $this->hasMany(Code::class);
    }
}
