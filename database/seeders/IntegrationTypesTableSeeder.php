<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class IntegrationTypesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('integration_types')->insert([
            ['name' => 'iiko', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'r_keeper', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
