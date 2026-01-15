<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\Translatable\HasTranslations;

class Fee extends Model
{
    use HasFactory;
    use HasTranslations;
    public $translatable = ['name'];
    protected $fillable=['name','type_id','amount','stage_id','classroom_id','year','description'];


    public function feetype(): HasOne
    {
        return $this->hasOne(FeeType::class,'id','type_id');
    }

    // علاقة بين الرسوم الدراسية والمراحل الدراسية لجب اسم المرحلة

    public function stage()
    {
        return $this->belongsTo('App\Models\Stage', 'stage_id');
    }


    // علاقة بين الصفوف الدراسية والرسوم الدراسية لجب اسم الصف

    public function classroom()
    {
        return $this->belongsTo('App\Models\Classroom', 'classroom_id');
    }

    public function feeinvoice(): HasMany
    {
        return $this->hasMany(FeeInvoice::class,'fee_id','id');
    }
    
}
