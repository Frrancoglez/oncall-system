<?php

namespace Database\Seeders;

use App\Models\OncallType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OncallTypesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $oncallTypes = [
            [
                'description' => 'Week',
                'value'       => 15.00
            ],
            [
                'description' => 'Weekend',
                'value'       => 30.00
            ],
        ];

        foreach($oncallTypes as $type)
        {
            OncallType::create([
                'description' => $type['description'],
                'value'       => $type['value']
            ]);
        }
    }
}
