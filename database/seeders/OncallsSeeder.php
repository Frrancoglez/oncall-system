<?php

namespace Database\Seeders;

use App\Models\Oncall;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OncallsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $oncalls = [
            [
                'date'        => '2026-10-10',
                'id_type'     => 1,
                'id_engineer' => 1
            ],
            [
                'date'        => '2026-12-12',
                'id_type'     => 2,
                'id_engineer' => 2
            ]
        ];

        foreach($oncalls as $oncall)
        {
            Oncall::create([
                'date'        => $oncall['date'],
                'id_type'     => $oncall['id_type'],
                'id_engineer' => $oncall['id_engineer']
            ]);
        }
    }
}
