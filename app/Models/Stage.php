<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

class Stage extends Model
{
    use HasFactory;
    use HasTranslations;

    public $translatable = ['stage_name'];
    protected $guarded = [];


    public function classrooms(): HasMany
{
    return $this->hasMany(Classroom::class);
}


}
