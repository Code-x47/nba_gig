<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SettingSeed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    //     DB::table('settings')
    //     ->insert([
    //       "type" => "payments",
    //       "name" => "Law Week Dues (5 & 9years)",
    //       "value" => "10000",
    //       "pay_code" => "code12",
    //       "created_at"=>"2025-10-24 22:53:39",
    //       "category" => "lwd-cat-b",
    //     ]);

    //      DB::table('settings')
    //     ->insert([
    //       "type" => "payments",
    //       "name" => "Law Week Dues (10 - 14years)",
    //       "value" => "15000",
    //       "pay_code" => "code13",
    //       "created_at"=>"2025-10-24 22:53:39",
    //       "category" => "lwd-cat-c",
    //     ]);

    //      DB::table('settings')
    //     ->insert([
    //       "type" => "payments",
    //       "name" => "Law Week Dues (15 & Above Years)",
    //       "value" => "20000",
    //       "pay_code" => "code14",
    //       "created_at"=>"2025-10-24 22:53:39",
    //       "category" => "lwd-cat-d",
    //     ]);

    //      DB::table('settings')
    //     ->insert([
    //       "type" => "payments",
    //       "name" => "Law Week Dues (SAN & AG)",
    //       "value" => "25000",
    //       "pay_code" => "code15",
    //       "created_at"=>"2025-10-24 22:53:39",
    //       "category" => "lwd-cat-e",
    //     ]);




    //     DB::table('settings')
    //     ->insert([
    //       "type" => "payments",
    //       "name" => "Building Levy (1 & 4years)",
    //       "value" => "5000",
    //       "pay_code" => "code16",
    //       "created_at"=>"2025-10-24 22:53:39",
    //       "category" => "bl-cat-a",
    //     ]);

    //      DB::table('settings')
    //     ->insert([
    //       "type" => "payments",
    //       "name" => "Building Levy (5 - 9years)",
    //       "value" => "10000",
    //       "pay_code" => "code17",
    //       "created_at"=>"2025-10-24 22:53:39",
    //       "category" => "bl-cat-b",
    //     ]);

    //      DB::table('settings')
    //     ->insert([
    //       "type" => "payments",
    //       "name" => "Building Levy(10 & 14 Years)",
    //       "value" => "15000",
    //       "pay_code" => "code18",
    //       "created_at"=>"2025-10-24 22:53:39",
    //       "category" => "bl-cat-c",
    //     ]);

    //      DB::table('settings')
    //     ->insert([
    //       "type" => "payments",
    //       "name" => "Building Levy (15 & Above)",
    //       "value" => "20000",
    //       "pay_code" => "code19",
    //       "created_at"=>"2025-10-24 22:53:39",
    //       "category" => "bl-cat-d",
    //     ]);


    //        DB::table('settings')
    //     ->insert([
    //       "type" => "payments",
    //       "name" => "Building Levy(SAN & AG)",
    //       "value" => "25000",
    //       "pay_code" => "code20",
    //       "created_at"=>"2025-10-24 22:53:39",
    //       "category" => "bl-cat-e",
    //     ]);



       DB::table('settings')->insert([
        "min_year" => 1,
        "max_year" => 4
       ]);

       DB::table('settings')->insert([
        "min_year" => 5,
        "max_year" => 9
       ]);

       DB::table('settings')->insert([
        "min_year" => 9,
        "max_year" => 14
       ]);

       DB::table('settings')->insert([
        "min_year" => 15,
        ]);

     }


}
