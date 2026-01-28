<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SizesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('sizes')->insert([
            'name'=>'No size',
        ]);
        DB::table('sizes')->insert([
            'name'=>'Small',
        ]);
        DB::table('sizes')->insert([
            'name'=>'Medium',
        ]);
        DB::table('sizes')->insert([
            'name'=>'Large',
        ]);
    }
}
