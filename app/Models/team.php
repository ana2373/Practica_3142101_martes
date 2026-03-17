<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class team extends Model
{   public function players(){
    return $this->hasMany(player::class);
}
public function president(){
    return $this->belongsTo(team::class);
}
public function games (){
    return $this->belongsTo(team::class,'team_game');
}
    use HasFactory;
}
