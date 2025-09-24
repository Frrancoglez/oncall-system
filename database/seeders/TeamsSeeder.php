<?php

namespace Database\Seeders;

use App\Models\Team;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TeamsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teams = [
            'Develop',
            'Qa',
            'Back Office'
        ];

        foreach($teams as $team)
        {
            Team::create([
                'name' => $team
            ]);
        }
    }
}
