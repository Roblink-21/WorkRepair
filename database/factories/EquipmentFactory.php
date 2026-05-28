<?php

namespace Database\Factories;

use App\Models\equipment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<equipment>
 */
class EquipmentFactory extends Factory
{
    protected $model = equipment::class;
    public function definition()
    {
        return [
            'name' => $this->faker->word(),
            'codeEquipment' => $this->faker->unique()->bothify('EQ-####'),
            'typeEquipment' => $this->faker->randomElement(['laptop', 'printer', 'router', 'monitor']),
            'brand' => $this->faker->company(),
            'model' => $this->faker->word(),
        ];
    }
}
