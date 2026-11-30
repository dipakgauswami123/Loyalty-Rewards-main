<?php

namespace Database\Factories;

use App\Models\Batch;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Model;

class BatchFactory extends Factory
{
    protected $model = Batch::class;

    public function definition()
    {
        return [
            'name' => $this->faker->word,
            'points_per_code' => $this->faker->numberBetween(5, 20),
            'voided' => false,
        ];
    }
}
