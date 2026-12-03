<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportTrainingRecord extends Model
{
    protected $table = 'b0498_record';

    protected $fillable = ['unit_code', 'plate_no', 'delivered', 'priority_band', 'money_amount', 'approved_flag'];

    protected $casts = ['delivered' => 'boolean', 'money_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
