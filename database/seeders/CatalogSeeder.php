<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Experiment;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
    $voda = Category::create([
        'name_c' => 'Voda',
        'description' => 'Experimenty zkoumající vlastnosti vody.',
        'image_c' => 'images/categories/voda.png',
        'color_c' => '#97daf9'
]);

    $vzduch = Category::create([
         'name_c' => 'Vzduch',
         'description' => 'Experimenty zkoumající vlastnosti vzduchu.',
         'image_c' => 'images/categories/vzduch.png',
        'color_c' => '#b3f8d6'
]);

        $experiment = Experiment::create([
            'title' => 'Sklenice vzhůru nohama',
            'introduction' => 'Dokáže vzduch zabránit vylití vody ze sklenice?',
            'materials' => 'Sklenice, voda, pevný papír.',
            'procedure' => 'Naplň sklenici vodou. Přikryj ji papírem, přidrž ho a otoč sklenici nad umyvadlem. Opatrně pusť papír.',
            'result' => 'Papír zůstane na sklenici a voda se nevylije.',
            'explanation' => 'Atmosférický tlak pomáhá udržet papír na místě.',
            'image_e' => 'images/experiments/sklenice.jpg',
        ]);

        $experiment->categories()->attach([
            $voda->id,
            $vzduch->id,
        ]);
    }
}