<?php

namespace Database\Seeders;

use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $owner = User::firstOrCreate(
            ['email' => 'owner@portfolio.test'],
            [
                'name' => 'Jobert Jan',
                'password' => 'password',
                'is_owner' => true,
                'email_verified_at' => now(),
            ],
        );

        User::firstOrCreate(
            ['email' => 'visitor@portfolio.test'],
            [
                'name' => 'Demo Visitor',
                'password' => 'password',
                'is_owner' => false,
                'email_verified_at' => now(),
            ],
        );

        $starterProjects = [
            [
                'title' => 'Campus Event Portal',
                'description' => 'A centralized student event listing and registration web app built with Laravel, Inertia, and Vue 3 so organizations can publish schedules and track attendance cleanly.',
                'category' => 'Web App',
                'project_url' => 'https://github.com/example/campus-event-portal',
            ],
            [
                'title' => 'Barangay Health Records System',
                'description' => 'A full-stack resident and check-up management system using PostgreSQL with role-based authentication, clean validation requests, and searchable patient summaries.',
                'category' => 'Full-Stack',
                'project_url' => 'https://github.com/example/barangay-health-records',
            ],
            [
                'title' => 'Personal Budget Tracker',
                'description' => 'A responsive mobile-first expense tracker designed with Tailwind CSS and Vue components for monitoring monthly allowances, categories, and savings goals.',
                'category' => 'UI & Frontend',
                'project_url' => null,
            ],
        ];

        foreach ($starterProjects as $projectData) {
            Project::firstOrCreate(
                ['title' => $projectData['title']],
                [
                    'user_id' => $owner->id,
                    'description' => $projectData['description'],
                    'category' => $projectData['category'],
                    'project_url' => $projectData['project_url'],
                ],
            );
        }

        ContactMessage::firstOrCreate(
            ['email' => 'maria.santos@example.com'],
            [
                'name' => 'Maria Santos',
                'message' => 'Hi Jobert! I saw your Campus Event Portal project and would love to collaborate on our upcoming department tech fair website.',
                'read_at' => null,
            ],
        );

        ContactMessage::firstOrCreate(
            ['email' => 'prof.delacruz@csu.edu.ph'],
            [
                'name' => 'Prof. Juan Dela Cruz',
                'message' => 'Great progress on your IT 110 portfolio dashboard. Please make sure PostgreSQL setup steps are documented clearly in your README.',
                'read_at' => now(),
            ],
        );
    }
}
