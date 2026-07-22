<?php

namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    protected $model = Order::class;    
    public function definition()
    {
        return [
            'name' => $this->faker->word(),
            'entry_date' => $this->faker->date(),
            'description_trouble' => $this->faker->text($maxNbChars = 100),
            'status' => $this->faker->randomElement(['0', '1', '2']),
        ];
    }
}
