<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reward;
use Illuminate\Http\Request;

class RewardAdminController extends Controller
{
    /** List all rewards with edit/delete links */
    public function index()
    {
        $rewards = Reward::orderBy('name')->get();
        return view('admin.rewards.index', compact('rewards'));
    }

    /** Show form to create a reward */
    public function create()
    {
        return view('admin.rewards.create');
    }

    /** Store a new reward */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'points_cost' => 'required|integer|min:1',
            'stock'       => 'required|integer|min:0',
        ]);
        Reward::create($data);
        return redirect()->route('admin.rewards.index')
                         ->with('status', 'Reward created successfully.');
    }

    /** Show edit form */
    public function edit(Reward $reward)
    {
        return view('admin.rewards.edit', compact('reward'));
    }

    /** Update reward */
    public function update(Request $request, Reward $reward)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'points_cost' => 'required|integer|min:1',
            'stock'       => 'required|integer|min:0',
        ]);
        $reward->update($data);
        return redirect()->route('admin.rewards.index')
                         ->with('status', 'Reward updated successfully.');
    }

    /** Delete reward */
    public function destroy(Reward $reward)
    {
        $reward->delete();
        return back()->with('status', 'Reward deleted.');
    }
}
