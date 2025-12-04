<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Weather extends Model
{
    protected $fillable = ['temperature','feels_like','location_id','condition_id','timestamp'];

    public function location(){
        return $this->belongsTo(Location::class);
    }

    public function condition(){
        return $this->belongsTo(Condition::class);
    }
}
