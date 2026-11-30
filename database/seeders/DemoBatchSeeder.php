<?php

namespace Database\Seeders;

use App\Models\Batch;
use App\Services\CodeService;
use Illuminate\Database\Seeder;

class DemoBatchSeeder extends Seeder
{
    /**
     * Create one demo batch with 5 codes and output the plaintext codes.
     */
    public function run(): void
    {
        // Create or update the batch
        $batch = Batch::updateOrCreate(
            ['name' => 'Demo Batch'],
            [
                'points_per_code' => 10,
                'voided' => false,
            ]
        );

        // Use the CodeService to generate 5 codes (plaintext only stored in $plainCodes)
        $codeService = app(CodeService::class);
        $plainCodes = $codeService->generate($batch, 5);

        // Print the codes to the console for the developer to copy
        $this->command->info('Demo Batch created – plaintext codes (one per line):');
        foreach ($plainCodes as $code) {
            $this->command->line($code);
        }
    }
}
