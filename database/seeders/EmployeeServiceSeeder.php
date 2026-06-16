<?php

namespace Database\Seeders;

use App\Models\EmployeeService;
use Illuminate\Database\Seeder;

class EmployeeServiceSeeder extends Seeder
{
    public function run(): void
    {
        $relations = [

            ['employee_id' => 1, 'service_id' => 1],
            ['employee_id' => 1, 'service_id' => 2],

            ['employee_id' => 2, 'service_id' => 3],
            ['employee_id' => 2, 'service_id' => 4],

            ['employee_id' => 3, 'service_id' => 5],

            ['employee_id' => 4, 'service_id' => 6],

            ['employee_id' => 5, 'service_id' => 7],
        ];

        foreach ($relations as $relation) {
            EmployeeService::create($relation);
        }
    }
}
