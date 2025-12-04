<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{

    protected $table = 'location';
    
    protected $fillable = ['country','city'];

    public function weather(){
        return $this->hasMany(Weather::class);
    }

    public function latestWeather(){
        return $this->hasOne(Weather::class)->latestOfMany();
    }
}
