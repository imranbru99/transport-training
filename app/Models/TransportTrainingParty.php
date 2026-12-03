<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportTrainingParty extends Model
{
    protected $table = 'b0498_party';

    protected $fillable = ['account_name', 'contact_name', 'credit_ok', 'channel_name', 'balance_due', 'approved_flag'];

    protected $casts = ['credit_ok' => 'boolean', 'balance_due' => 'decimal:2', 'approved_flag' => 'boolean'];
}
