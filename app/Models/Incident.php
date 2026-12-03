<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Incident extends Model
{

    protected $fillable = ['reference_code', 'incident_type_id', 'location_id', 'reporter_id', 'description', 'latitude', 'longitude', 'image_path'];

    public function incidentType(){
        return $this->belongsTo(IncidentType::class);
    }

    public function location(){
        return $this->belongsTo(Location::class);
    }

    public function reporter(){
        return $this->belongsTo(Reporter::class);
    }

    public function statusLogs(){
        return $this->hasMany(IncidentStatusLog::class);
    }

    public function latestStatusLogs(){
        return $this->hasOne(IncidentStatusLog::class)->latestOfMany();
    }
}
                