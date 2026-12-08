<?php

namespace Database\Seeders;

use App\Models\TeamMember;
use Illuminate\Database\Seeder;

class TeamMemberSeeder extends Seeder
{
    public function run(): void
    {
        TeamMember::firstOrCreate(['name' => 'Abdul Hannan Memon'], [
            'role' => 'Group Leader | Frontend & Analyst',
            'department' => 'Software Eng.',
            'focus' => 'Team coordination, UI/UX layout, navigation, and user experience.',
            'institution' => 'University of Sindh, Jamshoro',
            'status' => 'Verified'
        ]);

        TeamMember::firstOrCreate(['name' => 'Ali Hassan Chand'], [
            'role' => 'Tech Lead | Full-Stack Engineer',
            'department' => 'Software Eng.',
            'focus' => 'Technical strategy, backend implementation, and database systems.',
            'institution' => 'University of Sindh, Jamshoro',
            'status' => 'Verified'
        ]);

        TeamMember::firstOrCreate(['name' => 'Haris Ahmed Ansari'], [
            'role' => 'Researcher | Documentation',
            'department' => 'Software Eng.',
            'focus' => 'Functional food research, documentation, and quality assurance.',
            'institution' => 'University of Sindh, Jamshoro',
            'status' => 'Verified'
        ]);
    }
}