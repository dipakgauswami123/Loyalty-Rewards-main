<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Redemption;
use Illuminate\Http\Request;

class RedemptionController extends Controller
{
    /**
     * Show the logged‑in user's redemption history.
     */
    public function index(Request $request)
    {
        $redemptions = Redemption::where('user_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->with('reward')
            ->get();

        return view('redemptions.index', compact('redemptions'));
    }
}
