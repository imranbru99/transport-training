<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportTrainingSupply extends Model
{
    protected $table = 'b0498_supply';

    protected $fillable = ['supplier_name', 'item_name', 'contact_name', 'supply_note', 'tax_number', 'currency_code'];

    protected $casts = [];
}
