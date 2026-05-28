<?php

namespace Database\Factories;

use App\Models\customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<customer>
 */
class CustomerFactory extends Factory
{
   
    protected $model = Customer::class;
    public function definition()
    {
        return [

        'firstname' => $this->faker->firstName(),
        'lastname' => $this->faker->lastName(),
        'phone' => $this->faker->phoneNumber(),
        'address' => $this->faker->streetAddress(),
        'email' => $this->faker->unique()->safeEmail(),
        ];
    }
}
