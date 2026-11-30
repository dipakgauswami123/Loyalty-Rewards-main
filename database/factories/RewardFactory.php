<?php

namespace Database\Factories;

use App\Models\Reward;
use Illuminate\Database\Eloquent\Factories\Factory;

class RewardFactory extends Factory
{
    protected $model = Reward::class;

    public function definition(): array
    {
        return [
            'name'        => $this->faker->word(),
            'points_cost' => $this->faker->numberBetween(10, 100),
            'stock'       => $this->faker->numberBetween(1, 20),
        ];
    }
}
