<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ledger extends Model
{
    use HasFactory;

    protected $table = 'ledger'; // matches the migration table name

    protected $fillable = ['user_id', 'delta', 'reason'];

    /**
     * The user this ledger entry belongs to.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
