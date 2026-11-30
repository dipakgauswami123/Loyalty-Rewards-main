<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Redemption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RedemptionAdminController extends Controller
{
    /** List all redemptions with status */
    public function index()
    {
        $redemptions = Redemption::with(['user', 'reward'])
                                 ->orderByDesc('created_at')
                                 ->get();
        return view('admin.redemptions.index', compact('redemptions'));
    }

    /** Mark a pending redemption as fulfilled */
    public function fulfill(Redemption $redemption)
    {
        if ($redemption->status !== 'pending') {
            return back()->with('error', 'Only pending redemptions can be fulfilled.');
        }

        $redemption->update(['status' => 'fulfilled']);
        return back()->with('status', 'Redemption marked as fulfilled.');
    }
}
