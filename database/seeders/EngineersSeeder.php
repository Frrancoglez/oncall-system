<?php

namespace Database\Seeders;

use App\Models\Engineer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EngineersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $engineers = [
            [
                'name'    => 'Engineer 1',
                'phone'   => '+56911111111',
                'mail'    => 'engineer1@example.com',
                'id_team' => 1
            ],
            [
                'name'    => 'Engineer 2',
                'phone'   => '+56922222222',
                'mail'    => 'engineer2@example.com',
                'id_team' => 2
            ],
            [
                'name'    => 'Engineer 3',
                'phone'   => '+56933333333',
                'mail'    => 'engineer3@example.com',
                'id_team' => 3
            ]
        ];

        foreach($engineers as $engineer)
        {
            Engineer::create([
                'name'    => $engineer['name'],
                'phone'   => $engineer['phone'],
                'mail'    => $engineer['mail'],
                'id_team' => $engineer['id_team']
            ]);
        }
    }
}
