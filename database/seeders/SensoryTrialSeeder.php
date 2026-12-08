<?php

namespace Database\Seeders;

use App\Models\SensoryTrial;
use Illuminate\Database\Seeder;

class SensoryTrialSeeder extends Seeder
{
    public function run(): void
    {
        SensoryTrial::firstOrCreate(['batch_number' => 'NB-2026-CUP-01'], [
            'formulation_name' => 'Golden Sesame Prebiotic Cupcakes',
            'panelist_name'    => 'Lydia Shaloom',
            'panelist_role'    => 'Trained Descriptive',
            'evaluation_date'  => '2026-03-09',
            'taste_score'      => 96,
            'texture_score'    => 98,
            'aroma_score'      => 95,
            'appearance_score' => 96,
            'overall_score'    => 96.5,
            'hedonic_rating'   => 8.8,
            'notes'            => 'Superior crumb elasticity and uniform pore distribution. Completely masked green banana astringency through light cinnamon and coconut fat.'
        ]);

        SensoryTrial::firstOrCreate(['batch_number' => 'NB-2026-COK-02'], [
            'formulation_name' => 'Wholesome Oat & Sesame Cracked Cookies',
            'panelist_name'    => 'Aamna Siddiqui',
            'panelist_role'    => 'Student Researcher',
            'evaluation_date'  => '2026-03-10',
            'taste_score'      => 95,
            'texture_score'    => 97,
            'aroma_score'      => 96,
            'appearance_score' => 96,
            'overall_score'    => 96.0,
            'hedonic_rating'   => 8.7,
            'notes'            => 'Pleasant roasted notes from stoneground tahini and golden flaxseed. Crumb retains moisture over 5-day ambient shelf testing.'
        ]);

        SensoryTrial::firstOrCreate(['batch_number' => 'NB-2026-BAL-03'], [
            'formulation_name' => 'Raw Cacao & Walnut Vitality NutriBalls',
            'panelist_name'    => 'Noor-un-Nisa',
            'panelist_role'    => 'Student Researcher',
            'evaluation_date'  => '2026-03-10',
            'taste_score'      => 98,
            'texture_score'    => 96,
            'aroma_score'      => 98,
            'appearance_score' => 96,
            'overall_score'    => 97.0,
            'hedonic_rating'   => 9.0,
            'notes'            => 'Intense natural cacao notes seamlessly combined with finely milled walnut lipids. No synthetic gums needed for firm spherification.'
        ]);

        SensoryTrial::firstOrCreate(['batch_number' => 'NB-2026-CUP-02'], [
            'formulation_name' => 'Golden Sesame Prebiotic Cupcakes',
            'panelist_name'    => 'Dr. Asif Ali Shah',
            'panelist_role'    => 'Faculty Supervisor',
            'evaluation_date'  => '2026-03-11',
            'taste_score'      => 94,
            'texture_score'    => 95,
            'aroma_score'      => 94,
            'appearance_score' => 96,
            'overall_score'    => 95.0,
            'hedonic_rating'   => 8.5,
            'notes'            => 'Satisfactory specific loaf volume and cell aeration. Meets standard parameters for publication-grade functional formulation.'
        ]);
    }
}
