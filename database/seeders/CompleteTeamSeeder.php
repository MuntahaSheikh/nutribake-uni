<?php

namespace Database\Seeders;

use App\Models\TeamMember;
use Illuminate\Database\Seeder;

class CompleteTeamSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Software Engineering Team
        TeamMember::updateOrCreate(['name' => 'Abdul Hannan Memon'], [
            'role'        => 'Group Leader | Frontend & Analyst',
            'roll_no'     => '08/2K23/SWE',
            'badge'       => 'Founder & CEO, IDH',
            'department'  => 'Software Eng.',
            'group_type'  => 'software',
            'focus'       => 'Team coordination, UI/UX layout, navigation, and user experience.',
            'tags'        => 'Education, Frontend UI/UX, Python, AI',
            'institution' => 'University of Sindh, Jamshoro',
            'status'      => 'Verified'
        ]);

        TeamMember::updateOrCreate(['name' => 'Ali Hassan Chand'], [
            'role'        => 'Tech Lead | Full-Stack Engineer',
            'roll_no'     => '26/2K23/SWE',
            'badge'       => 'Founder & CTO, MWI',
            'department'  => 'Software Eng.',
            'group_type'  => 'software',
            'focus'       => 'Technical strategy, backend implementation, logic, and database systems.',
            'tags'        => 'Full-Stack Development, System Architecture, Project Management, React, Laravel',
            'institution' => 'University of Sindh, Jamshoro',
            'status'      => 'Verified'
        ]);

        TeamMember::updateOrCreate(['name' => 'Haris Ahmed Ansari'], [
            'role'        => 'Researcher | QA & Docs',
            'roll_no'     => '63/2K23/SWE',
            'badge'       => 'Software Researcher',
            'department'  => 'Software Eng.',
            'group_type'  => 'software',
            'focus'       => 'Functional food research, documentation, quality assurance, and system reliability.',
            'tags'        => 'MERN Stack Development, Software Testing & System Validation',
            'institution' => 'University of Sindh, Jamshoro',
            'status'      => 'Verified'
        ]);

        // 2. Nutrition & Food Science Team
        TeamMember::updateOrCreate(['name' => 'Aamna Siddiqui'], [
            'role'        => 'Student Researcher',
            'roll_no'     => null,
            'badge'       => 'Final-Year BS Nutrition & Food Science',
            'department'  => 'Food Science',
            'group_type'  => 'nutrition',
            'focus'       => 'Functional ingredient selection and dietary optimization for targeted health requirements.',
            'tags'        => 'Therapeutic Formulations, Macronutrient Balancing, Nutritional Profiling',
            'institution' => 'University of Sindh, Jamshoro',
            'status'      => 'Verified'
        ]);

        TeamMember::updateOrCreate(['name' => 'Lydia Shaloom'], [
            'role'        => 'Student Researcher',
            'roll_no'     => null,
            'badge'       => 'Final-Year BS Nutrition & Food Science',
            'department'  => 'Food Science',
            'group_type'  => 'nutrition',
            'focus'       => 'Complete sensory testing panels, comparing taste, texture, aroma, and mouthfeel.',
            'tags'        => 'Sensory Evaluation, Hedonic Scaling, Flavour & Texture Optimization',
            'institution' => 'University of Sindh, Jamshoro',
            'status'      => 'Verified'
        ]);

        TeamMember::updateOrCreate(['name' => 'Noor-un-Nisa'], [
            'role'        => 'Student Researcher',
            'roll_no'     => null,
            'badge'       => 'Final-Year BS Nutrition & Food Science',
            'department'  => 'Food Science',
            'group_type'  => 'nutrition',
            'focus'       => 'Controlled laboratory trials, hygiene protocols, storage testing, and allergen mitigation.',
            'tags'        => 'Food Safety & Quality, Shelf-Life Kinetics, Safe Food Formulation',
            'institution' => 'University of Sindh, Jamshoro',
            'status'      => 'Verified'
        ]);
    }
}
