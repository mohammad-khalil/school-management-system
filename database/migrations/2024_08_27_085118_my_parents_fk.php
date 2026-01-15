<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class MyParentsFk extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        
    
            Schema::table('my_parents', function(Blueprint $table) {
                $table->foreign('father_nationality_id')->references('id')->on('nationalities');
                $table->foreign('father_bloodtype_id')->references('id')->on('bloodtypes');
                //$table->foreign('Religion_Father_id')->references('id')->on('religions');
                $table->foreign('mother_nationality_id')->references('id')->on('nationalities');
                $table->foreign('mother_bloodtype_id')->references('id')->on('bloodtypes');
              //  $table->foreign('Religion_Mother_id')->references('id')->on('religions');
            });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
