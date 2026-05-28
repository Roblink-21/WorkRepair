<?php

namespace Database\Factories;

use App\Models\followUp;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<followUp>
 */
class FollowUpFactory extends Factory
{
    protected $model = followUp::class;
    public function definition()
    {
        return [
            'order_id' => $this->faker->numberBetween(1, 100),
            'start_date' => $this->faker->date(),
            'finish_date' => $this->faker->date(),
            'description' => $this->faker->sentence(),
        ];
    }
}
