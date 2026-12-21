<?php

namespace Tests\Feature\Admin;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ProjectManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_project_management_routes(): void
    {
        $project = Project::factory()->create();

        $this->get(route('admin.projects.index'))->assertRedirect(route('login'));
        $this->post(route('admin.projects.store'), ['title' => 'New'])->assertRedirect(route('login'));
        $this->put(route('admin.projects.update', $project), ['title' => 'Updated'])->assertRedirect(route('login'));
        $this->delete(route('admin.projects.destroy', $project))->assertRedirect(route('login'));
    }

    public function test_non_owner_users_are_denied_access_to_project_management(): void
    {
        $visitor = User::factory()->create(['is_owner' => false]);
        $project = Project::factory()->create();

        $this->actingAs($visitor)
            ->get(route('admin.projects.index'))
            ->assertForbidden();

        $this->actingAs($visitor)
            ->post(route('admin.projects.store'), [
                'title' => 'Unauthorized Project',
                'description' => 'Should not save.',
                'category' => 'Web App',
            ])
            ->assertForbidden();

        $this->actingAs($visitor)
            ->put(route('admin.projects.update', $project), [
                'title' => 'Hacked Title',
                'description' => 'Should not save.',
                'category' => 'Web App',
            ])
            ->assertForbidden();

        $this->actingAs($visitor)
            ->delete(route('admin.projects.destroy', $project))
            ->assertForbidden();

        $this->assertDatabaseHas('projects', ['id' => $project->id, 'title' => $project->title]);
        $this->assertDatabaseMissing('projects', ['title' => 'Unauthorized Project']);
    }

    public function test_owner_can_create_a_project(): void
    {
        $owner = User::factory()->owner()->create();

        $this->actingAs($owner)
            ->post(route('admin.projects.store'), [
                'title' => 'CSU Library Finder',
                'description' => 'A searchable campus library catalog built with Laravel and Vue.',
                'category' => 'Full-Stack',
                'project_url' => 'https://example.com/csu-library-finder',
            ])
            ->assertRedirect(route('admin.projects.index'));

        $this->assertDatabaseHas('projects', [
            'user_id' => $owner->id,
            'title' => 'CSU Library Finder',
            'category' => 'Full-Stack',
            'project_url' => 'https://example.com/csu-library-finder',
        ]);
    }

    public function test_creating_a_project_without_a_title_fails_validation_and_saves_nothing(): void
    {
        $owner = User::factory()->owner()->create();

        $this->actingAs($owner)
            ->from(route('admin.projects.index'))
            ->post(route('admin.projects.store'), [
                'title' => '',
                'description' => 'Missing title should fail.',
                'category' => 'Web App',
                'project_url' => null,
            ])
            ->assertRedirect(route('admin.projects.index'))
            ->assertSessionHasErrors('title');

        $this->assertDatabaseCount('projects', 0);
    }

    public function test_owner_can_view_manage_projects_page(): void
    {
        $owner = User::factory()->owner()->create();
        Project::factory()->count(2)->for($owner)->create();

        $this->actingAs($owner)
            ->get(route('admin.projects.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('admin/ManageProjects')
                ->has('projects', 2));
    }

    public function test_owner_can_edit_a_project(): void
    {
        $owner = User::factory()->owner()->create();
        $project = Project::factory()->for($owner)->create([
            'title' => 'Original Title',
        ]);

        $this->actingAs($owner)
            ->put(route('admin.projects.update', $project), [
                'title' => 'Updated Portfolio Project',
                'description' => 'Updated description stored in the database.',
                'category' => 'Full-Stack',
                'project_url' => 'https://example.com/updated-project',
            ])
            ->assertRedirect(route('admin.projects.index'));

        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'title' => 'Updated Portfolio Project',
            'category' => 'Full-Stack',
            'project_url' => 'https://example.com/updated-project',
        ]);
    }

    public function test_editing_a_project_without_a_title_fails_validation_and_saves_nothing(): void
    {
        $owner = User::factory()->owner()->create();
        $project = Project::factory()->for($owner)->create([
            'title' => 'Valid Original Title',
        ]);

        $this->actingAs($owner)
            ->from(route('admin.projects.index'))
            ->put(route('admin.projects.update', $project), [
                'title' => '',
                'description' => 'Some valid description.',
                'category' => 'Web App',
                'project_url' => null,
            ])
            ->assertRedirect(route('admin.projects.index'))
            ->assertSessionHasErrors('title');

        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'title' => 'Valid Original Title',
        ]);
    }

    public function test_owner_can_delete_a_project(): void
    {
        $owner = User::factory()->owner()->create();
        $project = Project::factory()->for($owner)->create();

        $this->actingAs($owner)
            ->delete(route('admin.projects.destroy', $project))
            ->assertRedirect(route('admin.projects.index'));

        $this->assertDatabaseMissing('projects', [
            'id' => $project->id,
        ]);
    }
}
