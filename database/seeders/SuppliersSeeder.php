<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SuppliersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // DB::table('suppliers')->insert([
        //     'name'=>'Anker',
        //     'phone_number'=>'+385999825567',
        //     'email'=>'ante.anker@gmail.com',
        //     'address'=>'Papalica 6, 21000 Split'
        // ]);
        //         DB::table('suppliers')->insert([
        //     'name'=>'Ugreem',
        //     'phone_number'=>'+385957879865',
        //     'email'=>'stipe.ugreen@gmail.com',
        //     'address'=>'Smunovica 9, 21210 Solin'
        // ]);
        DB::table('suppliers')->insert([
            'name'=>'Vinkovci d.o.o',
            'phone_number'=>'992258567',
            'email'=>'vinko.vinki@gmail.com',
            'address'=>'ul. Bana Josipa Jelacica 14, Vinkovci'
        ]);
    }
}
