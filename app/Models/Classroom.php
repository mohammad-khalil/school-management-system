<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

class Classroom extends Model
{
    use HasFactory;
    use HasTranslations;

    public $translatable = ['classroom_name'];
    protected $guarded = [];

    
    public function stage(): BelongsTo
    {
        return $this->belongsTo(Stage::class,'stage_id');
    }


    public function subjects(): HasMany
    {
        return $this->hasMany(Subject::class,'classroom_id');
    }

}
