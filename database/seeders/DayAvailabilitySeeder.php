<?php

namespace Database\Seeders;

use App\Models\DayAvailability;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DayAvailabilitySeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $days = [
            ['dayOfWeek' => 0, 'maxBookings' => 3, 'isActive' => true],  // Sat
            ['dayOfWeek' => 1, 'maxBookings' => 3, 'isActive' => true],  // Sun
            ['dayOfWeek' => 2, 'maxBookings' => 3, 'isActive' => true],  // Mon
            ['dayOfWeek' => 3, 'maxBookings' => 3, 'isActive' => true],  // Tue
            ['dayOfWeek' => 4, 'maxBookings' => 3, 'isActive' => true],  // Wed
            ['dayOfWeek' => 5, 'maxBookings' => 3, 'isActive' => true],  // Thu
            ['dayOfWeek' => 6, 'maxBookings' => 2, 'isActive' => false], // Fri
        ];

        foreach ($days as $day) {
            DayAvailability::firstOrCreate(
                ['dayOfWeek' => $day['dayOfWeek']],
                $day
            );
        }
    }
}
