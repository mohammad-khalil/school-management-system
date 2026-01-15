<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;
use Illuminate\Foundation\Auth\User as Authenticatable;
class Student extends Authenticatable
{
    use HasFactory;
    use HasTranslations;
    use SoftDeletes;

    public $translatable = ['name'];
    protected $guarded = [];

    function getname(){
        return $this->name;
    }

    function getemail(){
        return $this->email;
    }

    public function gender(): HasOne
    {
        return $this->hasOne(Gender::class,'id','gender_id');
    }

    public function nationality(): HasOne
    {
        return $this->hasOne(Nationality::class,'id','nationality_id');
    }

    public function stage(): BelongsTo
    {
        return $this->BelongsTo(Stage::class,'stage_id');
    }
    

    public function parent(): HasOne
    {
        return $this->HasOne(Myparent::class,'id','parent_id');
    }



    

    public function classroom(): BelongsTo
    {
        return $this->BelongsTo(Classroom::class,'classroom_id');
    }
    
        // علاقة بين الطلاب والصور لجلب اسم الصور  في جدول الطلاب
        public function images()
        {
            return $this->morphMany('App\Models\Image', 'imageable');
        }


        
   // علاقة بين جدول الطلاب وجدول الحضور والغياب
    public function attendance()
    {
        return $this->hasMany(Attendance::class, 'student_id');
    }
    
}
