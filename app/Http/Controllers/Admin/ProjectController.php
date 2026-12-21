<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProjectRequest;
use App\Http\Requests\Admin\UpdateProjectRequest;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    /**
     * Display the portfolio owner's project management page.
     */
    public function index(): Response
    {
        $projects = Project::query()
            ->latest()
            ->get(['id', 'title', 'description', 'category', 'project_url', 'created_at', 'updated_at']);

        return Inertia::render('admin/ManageProjects', [
            'projects' => $projects,
        ]);
    }

    /**
     * Store a newly created portfolio project.
     */
    public function store(StoreProjectRequest $request): RedirectResponse
    {
        /** @var User $owner */
        $owner = $request->user();

        $owner->projects()->create($request->validated());

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Project added successfully.',
        ]);

        return to_route('admin.projects.index');
    }

    /**
     * Update the specified portfolio project.
     */
    public function update(UpdateProjectRequest $request, Project $project): RedirectResponse
    {
        $project->update($request->validated());

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Project updated successfully.',
        ]);

        return to_route('admin.projects.index');
    }

    /**
     * Remove the specified portfolio project from storage.
     */
    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Project deleted.',
        ]);

        return to_route('admin.projects.index');
    }
}
