<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Project;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Display the authenticated dashboard.
     */
    public function __invoke(Request $request): Response
    {
        $user = $request->user();
        $isOwner = $user?->isOwner() === true;

        return Inertia::render('Dashboard', [
            'stats' => $isOwner ? [
                'projectsCount' => Project::query()->count(),
                'unreadMessagesCount' => ContactMessage::query()->whereNull('read_at')->count(),
                'totalMessagesCount' => ContactMessage::query()->count(),
            ] : null,
            'recentProjects' => $isOwner
                ? Project::query()
                    ->latest()
                    ->limit(3)
                    ->get(['id', 'title', 'description', 'category', 'project_url', 'created_at', 'updated_at'])
                : [],
        ]);
    }
}
