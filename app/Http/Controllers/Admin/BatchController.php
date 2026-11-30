<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Services\CodeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BatchController extends Controller
{
    /**
     * List all batches with stats.
     */
    public function index()
    {
        $batches = Batch::withCount([
            'codes as total_codes',
            'codes as claimed_codes' => function ($query) {
                $query->whereNotNull('claimed_by');
            },
        ])->get();

        return view('admin.batches.index', compact('batches'));
    }

    /**
     * Show form to create a new batch.
     */
    public function create()
    {
        return view('admin.batches.create');
    }

    /**
     * Store a new batch, generate codes, and return a CSV download.
     */
    public function store(Request $request, CodeService $codeService)
    {
        $data = $request->validate([
            'name'            => 'required|string|max:255',
            'points_per_code' => 'required|integer|min:1',
            'quantity'        => 'required|integer|min:1|max:1000',
        ]);

        DB::transaction(function () use ($data, $codeService, &$plainCodes) {
            $batch = Batch::create([
                'name' => $data['name'],
                'points_per_code' => $data['points_per_code'],
                'voided' => false,
            ]);

            // Generate plaintext codes (array of strings)
            $plainCodes = $codeService->generate($batch, $data['quantity']);
        });

        // Prepare CSV content – one code per line
        $csv = implode("\r\n", $plainCodes);

        $response = new StreamedResponse(function () use ($csv) {
            echo $csv;
        });
        $safeName = Str::slug($data['name']) ?: 'batch';
        $filename = "batch_{$safeName}_codes.csv";
        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', "attachment; filename=\"$filename\"");

        return $response;
    }

    /**
     * Void a batch – set voided flag to true.
     */
    public function void(Batch $batch)
    {
        $batch->update(['voided' => true]);
        return back()->with('status', "Batch '{$batch->name}' has been voided.");
    }
}
