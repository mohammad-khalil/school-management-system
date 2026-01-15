<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\Translatable\HasTranslations;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Auth;

class Teacher extends Authenticatable
{
    use HasFactory;
    use HasTranslations;
    
    public $translatable = ['name'];
    protected $guarded = [];

    function getname(){
        //return  Auth::guard('teacher')->name;
        ///return $this->name;
    }

    function getemail(){
        return $this->email;
    }

    public function gender(): HasOne
    {
        return $this->hasOne(Gender::class,'id','gender_id');
    }

    public function specialization(): HasOne
    {
        return $this->hasOne(Specialization::class,'id','specialization_id');
    }
}
