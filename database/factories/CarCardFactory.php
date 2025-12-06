<?php

namespace Database\Factories;

use App\Models\CarCard;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CarCard>
 */
class CarCardFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    protected $model = CarCard::class;
    
    public function definition(): array
    {
        return [
            'description' => $this->faker->paragraph(2),
            'price' => $this->faker->numberBetween(50, 5000000),
            'year' => $this->faker->year(),
            'mileage' => $this->faker->numberBetween(0, 300000),
            'availability' => $this->faker->randomElement(['available', 'sold', 'pending']),
            'location' => $this->faker->city(),
            'user_id' => \App\Models\User::factory(),
            'category_id' => $this->faker->numberBetween(1, 3),
            'model_id' => $this->faker->numberBetween(1, 6),
            'transmission_id' => $this->faker->numberBetween(1, 2),
            'bodywork_id' => $this->faker->numberBetween(1, 6),
            'color_id' => $this->faker->numberBetween(1, 10),
            'sign' => $this->faker->boolean(),
            'mark_id' => $this->faker->numberBetween(1, 19),
            'engine_id' => $this->faker->numberBetween(1, 2),
            'modification_id' => $this->faker->numberBetween(1, 3),
            'complectation_id' => $this->faker->numberBetween(1, 10),
            'drive_id'=> $this->faker->numberBetween(1, 3),
        ];
    }
}
