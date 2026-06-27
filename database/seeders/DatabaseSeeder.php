<?php

namespace Database\Seeders;

use App\Models\Participant;
use App\Models\Program;
use App\Models\User;
use App\Models\VolunteerProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            [
                'email' => 'admin@pibd.org',
            ],
            [
                'name' => 'PI-BD Super Admin',
                'phone' => '01700000000',
                'account_type' => 'super_admin',
                'status' => 'active',
                'email_verified_at' => now(),
                'password' => Hash::make('Admin@12345'),
            ]
        );

        Program::query()->updateOrCreate(
            [
                'slug' => 'road-safety-awareness',
            ],
            [
                'title' => 'Road Safety Awareness Program',
                'program_code' => 'PI-RSA',
                'type' => 'awareness',
                'short_description' =>
                    'Interactive road safety education for school students supported by trained volunteers.',
                'description' =>
                    'The Road Safety Awareness Program promotes safe road crossing, traffic sign knowledge, pedestrian behaviour, helmet use, seatbelt use and responsible road use.',
                'status' => 'published',
                'is_featured' => true,
                'sort_order' => 1,
            ]
        );

        Program::query()->updateOrCreate(
            [
                'slug' => 'learn-to-earn',
            ],
            [
                'title' => 'Learn to Earn',
                'program_code' => 'PI-LTE',
                'type' => 'skills',
                'short_description' =>
                    'Digital skills, English communication and freelancing support for youth.',
                'status' => 'published',
                'is_featured' => true,
                'sort_order' => 2,
            ]
        );

        Program::query()->updateOrCreate(
            [
                'slug' => 'essential-office-skills',
            ],
            [
                'title' => 'Essential Office Skills',
                'program_code' => 'PI-EOS',
                'type' => 'training',
                'short_description' =>
                    'Practical office applications, communication and professional skills training.',
                'status' => 'published',
                'is_featured' => true,
                'sort_order' => 3,
            ]
        );

        $volunteerUser = User::query()->updateOrCreate(
            [
                'phone' => '01700000001',
            ],
            [
                'name' => 'Sample Volunteer',
                'email' => 'volunteer@example.com',
                'phone_verified_at' => now(),
                'account_type' => 'volunteer',
                'status' => 'active',
                'password' => null,
            ]
        );

        VolunteerProfile::query()->firstOrCreate(
            [
                'user_id' => $volunteerUser->id,
            ],
            [
                'gender' => 'Female',
                'district' => 'Dhaka',
                'institution' => 'Sample University',
                'education_level' => 'Undergraduate',
                'preferred_program' => 'Road Safety Awareness Program',
                'application_status' => 'approved',
                'submitted_at' => now()->subDays(2),
                'approved_at' => now(),
                'information_confirmed' => true,
                'code_of_conduct_accepted' => true,
                'safeguarding_accepted' => true,
                'privacy_policy_accepted' => true,
                'communication_consent' => true,
            ]
        );

        Participant::query()->firstOrCreate(
            [
                'mobile' => '01700000002',
            ],
            [
                'full_name' => 'Sample Participant',
                'email' => 'participant@example.com',
                'gender' => 'Male',
                'district' => 'Bogura',
                'institution' => 'Sample School',
                'status' => 'active',
            ]
        );
    }
}