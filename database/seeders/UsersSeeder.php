<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        
        DB::table('users')->delete();

        $users = [
            'name'=> json_encode( ['en' => 'Mohammad Khalil' , 'ar' => 'محمد خليل']),

            'email' =>'mohammadkhalil@gmail.com',
            'password'=>Hash::make('123456789'),
        ];
        User::create($users);
    }
}
