<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class game extends Model
{public function team(){
    return $this->belongsTo(Team::class,'team_game');
}
public function goals(){
    return $this->hasMany(Goal::class);
}
    use HasFactory;
}
