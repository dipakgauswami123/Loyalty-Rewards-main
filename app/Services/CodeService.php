<?php

namespace App\Services;

use App\Models\Batch;
use App\Models\Code;
use Illuminate\Support\Facades\Config;

class CodeService
{
    /**
     * Generate $quantity new codes for the given batch.
     *
     * Each code is a 10‑character string drawn from the safe alphabet
     * (A‑Z without I/O and digits without 0/1) formatted as XXXXX‑XXXXX.
     * Only the hash is persisted; the plaintext codes are returned in an array.
     *
     * @param  \App\Models\Batch  $batch
     * @param  int  $quantity
     * @return array<string>  Plaintext codes
     */
    public function generate(Batch $batch, int $quantity): array
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $plainCodes = [];
        $generated = 0;

        while ($generated < $quantity) {
            // Build a 10‑character raw string
            $raw = '';
            for ($i = 0; $i < 10; $i++) {
                $idx = random_int(0, strlen($alphabet) - 1);
                $raw .= $alphabet[$idx];
            }
            // Insert hyphen after 5 characters for display
            $display = substr($raw, 0, 5) . '-' . substr($raw, 5);

            $hash = $this->hash($display);

            // Guard against the extremely rare collision
            if (Code::where('code_hash', $hash)->exists()) {
                // collision – just continue loop to generate a new one
                continue;
            }

            // Persist the hash only
            Code::create([
                'batch_id'  => $batch->id,
                'code_hash' => $hash,
                // claimed_by and claimed_at stay null until used
            ]);

            $plainCodes[] = $display;
            $generated++;
        }

        return $plainCodes;
    }

    /**
     * Produce the HMAC‑SHA256 hash of a normalized code.
     * The secret is read from config('app.code_hmac_secret'), which pulls
     * the value from the .env file (CODE_HMAC_SECRET).
     */
    public function hash(string $code): string
    {
        $normalized = $this->normalize($code);
        $secret = Config::get('app.code_hmac_secret');
        return hash_hmac('sha256', $normalized, $secret);
    }

    /**
     * Normalise a code string: trim, uppercase, and strip separators.
     */
    public function normalize(string $code): string
    {
        return preg_replace('/[^A-Z0-9]/', '', strtoupper(trim($code))) ?? '';
    }
}
