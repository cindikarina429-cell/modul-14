<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Employee;
use App\Models\Position;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('employees')->insert([
            [
                'firstname' => 'Cindy',
                'lastname' => 'Karina',
                'email'=> 'cindikarina429@gmail.com',
                'age' => 19,
                'position_id' => 1
            ],
            [
                'firstname' => 'Yashawini',
                'lastname' => '-',
                'email'=> 'yashawini@gmail.com',
                'age' => 19,
                'position_id' => 2
            ],
            [
                'firstname' => 'Nafisa',
                'lastname' => 'Robbiha',
                'email'=> 'nafisarobbiha@gmail.com',
                'age' => 20,
                'position_id' => 3
            ],
        ]);
        Employee::factory()
            ->count(10)
            ->recycle(Position::all())
            ->create();
    }
}
