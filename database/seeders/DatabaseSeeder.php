<?php

namespace Database\Seeders;

use App\Models\AvailabilitySlot;
use App\Models\MentorProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        User::updateOrCreate(
            ['email' => 'admin@mentor-mvp.local'],
            ['name' => 'Admin User', 'role' => 'admin', 'password' => $password]
        );

        $mentors = [
            [
                'name' => 'Ama Mensah',
                'email' => 'ama.mentor@mentor-mvp.local',
                'headline' => 'Full-Stack Laravel & Systems Mentor',
                'bio' => 'Architecture reviews, API design, and debugging.',
                'hourly_rate_cents' => 5000,
                'timezone' => 'Africa/Accra',
            ],
            [
                'name' => 'Kwame Boateng',
                'email' => 'kwame.mentor@mentor-mvp.local',
                'headline' => 'Applied ML & Data Pipelines Mentor',
                'bio' => 'Model evaluation, Python services, and SQL tuning.',
                'hourly_rate_cents' => 6000,
                'timezone' => 'Africa/Accra',
            ],
        ];

        foreach ($mentors as $i => $data) {
            $mentor = User::updateOrCreate(
                ['email' => $data['email']],
                ['name' => $data['name'], 'role' => 'mentor', 'password' => $password]
            );

            $profile = MentorProfile::updateOrCreate(
                ['user_id' => $mentor->id],
                [
                    'headline' => $data['headline'],
                    'bio' => $data['bio'],
                    'hourly_rate_cents' => $data['hourly_rate_cents'],
                    'timezone' => $data['timezone'],
                    'is_active' => true,
                ]
            );

            for ($slot = 1; $slot <= 2; $slot++) {
                $start = now()->addDays($i + $slot)->setTime(14, 0);
                AvailabilitySlot::firstOrCreate(
                    [
                        'mentor_profile_id' => $profile->id,
                        'starts_at' => $start,
                    ],
                    [
                        'ends_at' => (clone $start)->addHour(),
                        'is_booked' => false,
                    ]
                );
            }
        }

        foreach (['mentee1@mentor-mvp.local' => 'Kofi Mentee', 'mentee2@mentor-mvp.local' => 'Esi Mentee'] as $email => $name) {
            User::updateOrCreate(
                ['email' => $email],
                ['name' => $name, 'role' => 'mentee', 'password' => $password]
            );
        }
    }
}
