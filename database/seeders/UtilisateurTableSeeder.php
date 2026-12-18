<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UtilisateurTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('users')->insert([
            [
            'name'=>'eric',
            'email'=>'eric@gmail.com',
            'password' =>('1234'),
            'role'=>null,
            'ville'=>'cotonou',
            'telephone'=>93343666,
            'photo_profil'=>'pneu.jpg',
            ],

            [
                'name'=>'ama',
                'email'=>'ama@gmail.com',
                'password' =>('12345'),
                'role'=>null,
                'ville'=>'porto-novo',
                'telephone'=>93343666,
                'photo_profil'=>'cailloux2.jpg',
                ],
            ]);










    }
}
