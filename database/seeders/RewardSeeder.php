<?php

namespace Database\Seeders;

use App\Models\Reward;
use Illuminate\Database\Seeder;

class RewardSeeder extends Seeder
{
    /**
     * Create three sample rewards.
     */
    public function run(): void
    {
        $samples = [
            ['name' => 'Coffee Mug',      'points_cost' => 30, 'stock' => 10],
            ['name' => 'T-Shirt',         'points_cost' => 50, 'stock' => 5],
            ['name' => 'Discount Voucher','points_cost' => 100,'stock' => 2],
        ];

        foreach ($samples as $data) {
            Reward::updateOrCreate(['name' => $data['name']], $data);
            $this->command->info("Reward created: {$data['name']} ({$data['points_cost']} pts, stock {$data['stock']})");
        }
    }
}
