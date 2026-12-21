<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_portfolio_renders_latest_projects_first(): void
    {
        $owner = User::factory()->owner()->create();

        $older = Project::factory()->for($owner)->create([
            'title' => 'Older Project',
            'created_at' => now()->subDays(5),
        ]);

        $newer = Project::factory()->for($owner)->create([
            'title' => 'Newer Project',
            'created_at' => now()->subDay(),
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Welcome')
                ->has('projects', 2)
                ->where('projects.0.id', $newer->id)
                ->where('projects.0.title', 'Newer Project')
                ->where('projects.1.id', $older->id)
                ->where('projects.1.title', 'Older Project'));
    }

    public function test_public_portfolio_renders_cleanly_with_no_projects(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Welcome')
                ->has('projects', 0));
    }
}
