<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportTrainingDiary extends Model
{
    protected $table = 'b0498_diary';

    protected $fillable = ['entry_title', 'happened_at', 'owner_name', 'follow_up_on', 'cost_impact', 'next_step'];

    protected $casts = ['happened_at' => 'datetime', 'follow_up_on' => 'date', 'cost_impact' => 'decimal:2'];
}
