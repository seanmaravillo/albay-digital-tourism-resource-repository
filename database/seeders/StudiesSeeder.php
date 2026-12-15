<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StudiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('studies')->insert([
            [
                'study_title' => 'Study 3: Discovering Albay: Mapping of Tourist Attractions and Destinations',
                'study_short_desc' => 'This dataset contains information about tourist attractions in Albay, Philippines.',
                'rows' => 4,
                'columns' => 4
            ],
            [
                'study_title' => 'Study 4: Taste Trails of Albay: Mapping Culinary Heritage and Food Tourism Destinations',
                'study_short_desc' => 'This dataset contains information about food establishments in Albay, Philippines.',
                'rows' => 4,
                'columns' => 4
            ],
            [
                'study_title' => 'Study 5: Profiling of Tourism Enterprises and Visitor Support Services in Albay',
                'study_short_desc' => 'This dataset contains information about tourism enterprises in Albay, Philippines.',
                'rows' => 4,
                'columns' => 4
            ],
            [
                'study_title' => 'Study 6: Celebrating Albay: Mapping Festivals and Cultural Heritage Resources',
                'study_short_desc' => 'This dataset contains information about cultural heritage in Albay, Philippines.',
                'rows' => 4,
                'columns' => 4
            ],
            [
                'study_title' => 'Study 7: Assessment and Digital Database of Community-Based Tourism Activities in Albay',
                'study_short_desc' => 'This dataset contains information about tourism activities in Albay, Philippines.',
                'rows' => 4,
                'columns' => 4
            ],
            [
                'study_title' => 'Study 8: Flavors of Albay: Pasalubong Tourism Resources',
                'study_short_desc' => 'This dataset contains information about pasalubong centers in Albay, Philippines.',
                'rows' => 4,
                'columns' => 4
            ],
        ]);
    }
}
