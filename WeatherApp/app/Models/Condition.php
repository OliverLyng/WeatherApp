<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Condition extends Model
{
    protected $table = 'condition';

    protected $fillable =['text','icon'];

    public function weather(){
        return $this->hasMany(Weather::class);
    }
}
