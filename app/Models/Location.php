<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{

    protected $fillable = ['name', 'latitude', 'longitude'];

    public function incidents(){
        return $this->hasMany(Incident::class);
    }
}
