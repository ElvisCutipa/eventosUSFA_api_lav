<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    protected $model = Event::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'category' => fake()->randomElement(['Academico', 'Tecnologia', 'Cultural', 'Deportivo']),
            'event_date' => fake()->dateTimeBetween('+1 day', '+1 month')->format('Y-m-d'),
            'location' => fake()->city(),
            'capacity' => fake()->numberBetween(20, 200),
        ];
    }
}