<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // DB::table('products')->insert([
        //     'name'=>'Anker 20000mah',
        //     'description'=>'Powerbank',
        //     'quantity'=>10,
        //     'price'=>149.99,
        //     'category_id'=>1,
        //     'supplier_id'=>1,
        //     'user_id'=>1
        // ]);
        // DB::table('products')->insert([
        //     'name'=>'Ugreen 25000mah',
        //     'description'=>'Powerbank',
        //     'quantity'=>8,
        //     'price'=>189.99,
        //     'category_id'=>1,
        //     'supplier_id'=>2,
        //     'user_id'=>1
        // ]);
        // DB::table('products')->insert([
        //     'name'=>'Razor MS1090',
        //     'description'=>'Mouse',
        //     'quantity'=>2,
        //     'price'=>129.99,
        //     'category_id'=>2,
        //     'supplier_id'=>3,
        //     'user_id'=>1
        // ]);
        DB::table('products')->insert([
            'name'=>'Tarzan',
            'description'=>'Sadrzi dva velika kamena i Bonsai stablo. Srednji sloj zemlje je zute boje.',
            'quantity'=>10,
            'price'=>129.99,
            'code'=>2222,
            'category_id'=>1,
            'supplier_id'=>1,
            'user_id'=>1
        ]);
    }
}
