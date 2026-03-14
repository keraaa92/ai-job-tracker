<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\JobApplication;
use Illuminate\Support\Facades\DB;

class JobApplicationSeeder extends Seeder
{
    public function run(): void
    {
        // Get first user (or change email if needed)
        $user = User::first();

        if (!$user) {
            $this->command->info('No users found. Please create a user first.');
            return;
        }

        $applications = [
            [
                'company_name' => 'Google',
                'job_title' => 'Backend Developer',
                'job_description' => 'Develop scalable backend systems using Laravel and microservices.',
                'status' => 'applied',
                'application_date' => now()->subDays(10),
                'match_score' => 87.50,
            ],
            [
                'company_name' => 'Amazon',
                'job_title' => 'Software Engineer',
                'job_description' => 'Work on distributed systems and cloud infrastructure.',
                'status' => 'interview',
                'application_date' => now()->subDays(5),
                'match_score' => 91.20,
            ],
            [
                'company_name' => 'Meta',
                'job_title' => 'Full Stack Developer',
                'job_description' => 'Build modern web applications with strong backend integration.',
                'status' => 'offered',
                'application_date' => now(),
                'match_score' => 78.30,
            ],
        ];

        foreach ($applications as $application) {
            JobApplication::create([
                'user_id' => $user->id,
                'company_name' => $application['company_name'],
                'job_title' => $application['job_title'],
                'job_description' => $application['job_description'],
                'status' => $application['status'],
                'application_date' => $application['application_date'],
                'match_score' => $application['match_score'],
            ]);
        }

        $this->command->info('Job applications seeded successfully.');
    }
}
