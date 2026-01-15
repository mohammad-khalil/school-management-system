<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function quizze(): BelongsTo
    {
        return $this->belongsTo(Quizze::class,'quizze_id');
    }

    public function choices(): HasMany
    {
        return $this->hasMany(Choice::class);
    }

    public function connections(): HasMany
    {
        return $this->hasMany(Connection::class);
    }

   
}
