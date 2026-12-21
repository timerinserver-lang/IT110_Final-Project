<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->owner(),
            'title' => fake()->sentence(3),
            'description' => fake()->paragraph(2),
            'category' => fake()->randomElement(['Web App', 'Full-Stack', 'UI & Frontend', 'API']),
            'project_url' => fake()->optional(0.8)->url(),
        ];
    }
}
