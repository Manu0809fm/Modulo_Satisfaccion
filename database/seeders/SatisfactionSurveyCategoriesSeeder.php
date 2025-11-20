<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SatisfactionSurveyCategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('satisfaction_survey_categories')->insert([
            [
                'id_category' => 1,
                'category_name' => 'Infraestructura',
                'description' => 'Evaluación de la infraestructura de la universidad',
            ],
            [
                'id_category' => 2,
                'category_name' => 'Docencia',
                'description' => 'Evaluación de la calidad docente',
            ],
            [
                'id_category' => 3,
                'category_name' => 'Servicios',
                'description' => 'Evaluación de servicios académicos y administrativos',
            ],
        ]);
    }
}
