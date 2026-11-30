<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notification;

class User extends Authenticatable
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin',
    ];

    /**
     * Relationship: codes claimed by this user.
     */
    public function claimedCodes()
    {
        return $this->hasMany(Code::class, 'claimed_by');
    }

    /**
     * Relationship: ledger entries for this user.
     */
    public function ledgerEntries()
    {
        return $this->hasMany(Ledger::class);
    }

    /**
     * Relationship: redemptions made by this user.
     */
    public function redemptions()
    {
        return $this->hasMany(Redemption::class);
    }

    /**
     * Calculate the current points balance.
     * Returns the sum of all ledger deltas for the user.
     */
    public function balance(): int
    {
        return (int) $this->ledgerEntries()->sum('delta');
    }
}
