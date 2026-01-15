<?php

namespace Database\Seeders;

use App\Models\Bloodtype;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BloodtypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('bloodtypes')->delete();
        $bgs=['O-','O+','A-','A+','B-','B+','AB-','AB+'];
        foreach($bgs as $bg){
            Bloodtype::create(['bloodtype_name'=>$bg]);
        }
    }
}
