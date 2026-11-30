<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Redemption extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'reward_id', 'status'];

    /**
     * The user who made this redemption.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The reward that was redeemed.
     */
    public function reward()
    {
        return $this->belongsTo(Reward::class);
    }
}
