<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('settings')->delete();

      
        $data = [
            ['key' => 'current_session', 'value' => '2023-2024'],
            ['key' => 'school_title', 'value' => 'TIS'],
            ['key' => 'school_name', 'value' => 'Technology International School'],
            ['key' => 'end_first_term', 'value' => '01-09-2023'],
            ['key' => 'end_second_term', 'value' => '01-06-2024'],
            ['key' => 'phone', 'value' => '0317185123'],
            ['key' => 'address', 'value' => 'Homs'],
            ['key' => 'school_email', 'value' => 'techschool@it.com'],
            ['key' => 'logo', 'value' => '1.jpg'],
        ];

        DB::table('settings')->insert($data);
    }
}
