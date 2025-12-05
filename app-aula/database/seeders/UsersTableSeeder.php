<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UsersTableSeeder extends Seeder
{

    public function run(): void
    {
        //create mutiple users
        DB::table('users')->insert([
            [
                'username' => 'user1@gmail.com',
                'password' => bcrypt('q1w2e3'),
                'created_at' => date('Y-m-d H:i:s'),
            ],

            [
                'username' => 'user2@gmai.com',
                'password' => bcrypt('q1w2e3'),
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username' => 'user3@gmail.com',
                'password' => bcrypt('q1w2e3'),
                'created_at' => date('Y-m-d H:i:s'),
            ]
            ]);
    }
}
