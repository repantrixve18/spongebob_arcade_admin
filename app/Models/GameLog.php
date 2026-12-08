<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameLog extends Model
{
    protected $fillable = [
        'player_name',
        'game_name',
        'character_used',
        'score',
    ];
}