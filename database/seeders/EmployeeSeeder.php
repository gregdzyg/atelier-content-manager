<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $employees = [
            [
                'first_name' => 'Anna',
                'last_name' => 'Kowalska',
                'email' => 'anna.kowalska@atelier.local',
                'phone_number' => '501234567',
                'position' => 'Stylistka brwi',
                'description' => 'Specjalizuje się w stylizacji brwi, laminacji oraz hennie pudrowej.',
            ],
            [
                'first_name' => 'Katarzyna',
                'last_name' => 'Nowak',
                'email' => 'katarzyna.nowak@atelier.local',
                'phone_number' => '502345678',
                'position' => 'Stylistka rzęs',
                'description' => 'Zajmuje się przedłużaniem i zagęszczaniem rzęs metodami klasycznymi oraz objętościowymi.',
            ],
            [
                'first_name' => 'Monika',
                'last_name' => 'Zielińska',
                'email' => 'monika.zielinska@atelier.local',
                'phone_number' => '503456789',
                'position' => 'Stylistka paznokci',
                'description' => 'Wykonuje manicure hybrydowy, stylizacje żelowe oraz pielęgnację dłoni.',
            ],
            [
                'first_name' => 'Julia',
                'last_name' => 'Wiśniewska',
                'email' => 'julia.wisniewska@atelier.local',
                'phone_number' => '504567890',
                'position' => 'Makijażystka',
                'description' => 'Specjalizuje się w makijażu okolicznościowym, ślubnym i biznesowym.',
            ],
            [
                'first_name' => 'Natalia',
                'last_name' => 'Wójcik',
                'email' => 'natalia.wojcik@atelier.local',
                'phone_number' => '505678901',
                'position' => 'Kosmetolog',
                'description' => 'Zajmuje się zabiegami pielęgnacyjnymi twarzy oraz konsultacjami kosmetologicznymi.',
            ],
        ];

        foreach ($employees as $employee) {
            Employee::create($employee);
        }
    }
}
