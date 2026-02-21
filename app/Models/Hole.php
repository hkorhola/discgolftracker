<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hole extends Model
{
    /** @use HasFactory<\Database\Factories\HoleFactory> */
    use HasFactory;

    protected $fillable = [
        'course_id',
        'number',
        'par',
        'distance_meters',
        'label',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function scores()
    {
        return $this->hasMany(RoundScore::class);
    }
}
