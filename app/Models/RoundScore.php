<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoundScore extends Model
{
    /** @use HasFactory<\Database\Factories\RoundScoreFactory> */
    use HasFactory;

    protected $fillable = [
        'round_id',
        'hole_id',
        'strokes',
    ];

    public function round()
    {
        return $this->belongsTo(Round::class);
    }

    public function hole()
    {
        return $this->belongsTo(Hole::class);
    }
}
