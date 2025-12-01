<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('users')->insert([
            'name' => 'admin',
            'username' => 'admin',
            'phone' => '0101001001',
            'job' => 1,
            'active'=>1,
            'email' => 'admin@admin.com ',
            'password' => Hash::make(123),
            'clinic_id' => 1,
        ]);
    }
}
