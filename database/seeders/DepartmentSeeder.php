<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Department;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            ['name' => 'Sales',      'description' => 'Sales and Business Development'],
            ['name' => 'HR',         'description' => 'Human Resources'],
            ['name' => 'IT',         'description' => 'Information Technology'],
            ['name' => 'Marketing',  'description' => 'Marketing and Communications'],
            ['name' => 'Finance',    'description' => 'Finance and Accounting'],
            ['name' => 'Operations', 'description' => 'Operations Management'],
        ];

        foreach ($departments as $dept) {
            Department::create($dept);
        }
    }
}
