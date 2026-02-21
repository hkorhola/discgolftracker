<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@discgolf.local',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        User::factory()->create([
            'name' => 'Player One',
            'email' => 'player@discgolf.local',
            'role' => 'player',
            'password' => Hash::make('password'),
        ]);

        $course = Course::create([
            'name' => 'Willow Creek Park',
            'location' => 'Helsinki, FI',
            'description' => 'A mixed-wood course with short technical lines and a few open bomber holes.',
            'holes_count' => 9,
            'par_total' => 27,
            'is_active' => true,
            'created_by' => $admin->id,
        ]);

        $holes = [
            ['number' => 1, 'par' => 3, 'distance_meters' => 78, 'label' => 'Pine Tunnel'],
            ['number' => 2, 'par' => 3, 'distance_meters' => 92, 'label' => 'Creek Bend'],
            ['number' => 3, 'par' => 3, 'distance_meters' => 110, 'label' => 'Open Meadow'],
            ['number' => 4, 'par' => 3, 'distance_meters' => 85, 'label' => 'Oak Alley'],
            ['number' => 5, 'par' => 3, 'distance_meters' => 105, 'label' => 'Slope Shot'],
            ['number' => 6, 'par' => 3, 'distance_meters' => 74, 'label' => 'Creekside'],
            ['number' => 7, 'par' => 3, 'distance_meters' => 98, 'label' => 'Hillside'],
            ['number' => 8, 'par' => 3, 'distance_meters' => 123, 'label' => 'Long Lane'],
            ['number' => 9, 'par' => 3, 'distance_meters' => 88, 'label' => 'Home Stretch'],
        ];

        $course->holes()->createMany($holes);
    }
}
