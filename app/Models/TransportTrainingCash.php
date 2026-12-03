<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportTrainingCash extends Model
{
    protected $table = 'b0498_cash';

    protected $fillable = ['money_title', 'payer_name', 'tax_amount', 'paid_amount', 'currency_code', 'money_note'];

    protected $casts = ['tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
