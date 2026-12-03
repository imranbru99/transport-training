<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportTrainingCrew extends Model
{
    protected $table = 'b0498_crew';

    protected $fillable = ['crew_name', 'role_title', 'hours_week', 'station_name', 'badge_code', 'crew_note'];

    protected $casts = [];
}
