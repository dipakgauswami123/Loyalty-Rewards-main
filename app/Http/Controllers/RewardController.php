<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Reward;
use Illuminate\Http\Request;

class RewardController extends Controller
{
    /**
     * Show the catalog of rewards.
     */
    public function index()
    {
        $rewards = Reward::orderBy('name')->get();
        return view('rewards.index', compact('rewards'));
    }
}
