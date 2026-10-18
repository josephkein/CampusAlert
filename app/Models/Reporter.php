<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reporter extends Model
{
    protected $fillable = ['first_name', 'last_name', 'school_id', 'reporter_type', 'contact_number'];

    public function incidents(){
        return $this->hasMany(Incident::class);
    }
}
