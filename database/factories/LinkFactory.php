<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Link;
use App\Models\User;
use DateTime;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Link>
 */
class LinkFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "id" => $this->faker->uuid(),
            "created_at" => $this->faker->dateTime(),
            "updated_at" => $this->deletedAt(),
            "deleted_at" => $this->deletedAt(),
            "origin" => $this->faker->url(),
            "short" => $this->faker->unique()->bothify("##*#**#*"),
            "user_id" => User::inRandomOrder()->first()->id,
            "clicks_count" => rand(0, 5_000),
        ];
    }

    private function deletedAt(): ?DateTime
    {
        return rand(0, 1) == 1 ? $this->faker->dateTime() : null;
    }
}
