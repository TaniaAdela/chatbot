<?php

namespace Database\Seeders;

use App\Models\User; 
use Illuminate\Database\Console\seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DummyUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $userData = [
            [
                'name'=>'operator',
                'email'=>'operator@gamil.com',
                'role'=>'operator',
                'password'=>bcrypt('123456')
            ],
             [
                'name'=>'mahasiswa',
                'email'=>'mahasiswa@gamil.com',
                'role'=>'mahasiswa',
                'password'=>bcrypt('123456')
            ],
             [
                'name'=>'dosen',
                'email'=>'dosen@gamil.com',
                'role'=>'dosen',
                'password'=>bcrypt('123456')
            ],
        ];

        foreach ($userData as $key => $val) {
            User::create($val);
        }
    }
}
